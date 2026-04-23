axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 25,
        cantidad_total_registros: 0,
        string_de_busqueda: '',
        string_de_busqueda_cache: '',
        recompensas: [],
        recompensas_expandidas: {},
        cargando: false,
        objeto_recompensa:
        {
            ID: null,
            ACTIVO: true,
            NOMBRE: '',
            DESCRIPCION: '',
            IMAGEN: '',
            DOCUMENTO: ''
        },
        accion_db: '',
        modal: null,
        preview_imagen: null,
        preview_documento: null,
        nombre_documento: '',
        tipo_documento: null
    },

    mounted: function()
    {
        this.get_all_recompensas()
        this.inicializar_dropzone()
    },

    methods:
    {
        get_all_recompensas: async function()
        {
            this.cargando = true;
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/recompensas/get_all_recomepensas/', { params: { string_de_busqueda: this.string_de_busqueda, elementos_por_pagina: this.cantidad_registros_elegida, pagina: this.pagina_actual } });
            if(response.data.response == "success")
            {
                this.string_de_busqueda_cache = this.string_de_busqueda
                this.recompensas = response.data.data.REGISTROS
                this.cantidad_total_registros = response.data.data.TOTAL
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1
                this.recompensas.forEach(recompensa =>
                {
                    if(!this.recompensas_expandidas[recompensa.ID])
                    {
                        this.$set(this.recompensas_expandidas, recompensa.ID, false);
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    confirmButtonText: 'OK'
                });
            }
            this.cargando = false;
        },

        toggle_expandir: async function(id_recompensa)
        {
            const esta_expandida = this.recompensas_expandidas[id_recompensa];
            this.$set(this.recompensas_expandidas, id_recompensa, !esta_expandida);

            if(!esta_expandida)
            {
                const recompensa = this.recompensas.find(r => r.ID === id_recompensa);
                if(recompensa && (!recompensa.OPCIONES || recompensa.OPCIONES.length === 0))
                {
                    let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/recompensas/get_all_recomepensas/', { params: { string_de_busqueda: this.string_de_busqueda, elementos_por_pagina: this.cantidad_registros_elegida, pagina: this.pagina_actual, incluir_opciones: 1 } });
                    if(response.data.response == "success")
                    {
                        const recompensa_con_opciones = response.data.data.REGISTROS.find(r => r.ID === id_recompensa);
                        if(recompensa_con_opciones)
                        {
                            this.$set(recompensa, 'OPCIONES', recompensa_con_opciones.OPCIONES || []);
                        }
                    }
                }
            }
        },

        ir_a_opciones: function(id_recompensa)
        {
            window.location.href = './?view=cursos-recompensa-opciones&id_recompensa=' + id_recompensa;
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_all_recompensas();
        },

        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.get_all_recompensas();
        },

        mover_pagina: async function(_p)
        {
            this.pagina_actual = _p;
            await this.get_all_recompensas();
        },

        buscar: async function()
        {
            this.ir_inicio();
            await this.get_all_recompensas();
        },

        abrir_modal: async function(accion, obj)
        {
            this.accion_db = accion
            if(accion === 'guardar')
            {
                document.getElementById("modal-nuevo-recompensa-label").innerText = 'Agregar recompensa'
                this.objeto_recompensa.ID = null
                this.objeto_recompensa.ACTIVO = true
                this.objeto_recompensa.NOMBRE = ''
                this.objeto_recompensa.DESCRIPCION = ''
                this.objeto_recompensa.IMAGEN = ''
                this.objeto_recompensa.DOCUMENTO = ''
                this.preview_imagen = null
                this.preview_documento = null
                this.nombre_documento = ''
                this.tipo_documento = null
            }
            else if(accion === 'actualizar')
            {
                document.getElementById("modal-nuevo-recompensa-label").innerText = 'Editar recompensa'
                let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/recompensas/get_recompensa', { params: { ID: obj.ID } });
                if(response.data.response == "success")
                {
                    this.objeto_recompensa.ID = parseInt(obj.ID)
                    this.objeto_recompensa.ACTIVO = response.data.data.ACTIVO == 1 ? true : false
                    this.objeto_recompensa.NOMBRE = response.data.data.NOMBRE
                    this.objeto_recompensa.DESCRIPCION = response.data.data.DESCRIPCION
                    this.objeto_recompensa.IMAGEN = response.data.data.IMAGEN
                    this.objeto_recompensa.DOCUMENTO = response.data.data.DOCUMENTO || ''
                    this.preview_imagen = response.data.data.IMAGEN ? this.ruta_a_imagen(response.data.data.IMAGEN) : null
                    if(response.data.data.DOCUMENTO)
                    {
                        const es_imagen = /\.(jpg|jpeg|png|gif)$/i.test(response.data.data.DOCUMENTO);
                        if(es_imagen)
                        {
                            this.preview_documento = this.ruta_a_imagen(response.data.data.DOCUMENTO);
                        }
                        else
                        {
                            this.preview_documento = 'pdf';
                            this.nombre_documento = response.data.data.DOCUMENTO;
                        }
                        this.tipo_documento = es_imagen ? 'image' : 'pdf';
                    }
                    else
                    {
                        this.preview_documento = null;
                        this.nombre_documento = '';
                        this.tipo_documento = null;
                    }
                }
                else
                {
                    Swal.fire(
                    {
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        confirmButtonText: 'OK'
                    });
                    return;
                }
            }
            this.modal = new bootstrap.Modal(document.getElementById("modal-recompensa"));
            this.modal.show();
        },

        guardar_imagen: async function(event)
        {
            const file = event.target.files[0];
            if(!file)
            {
                return;
            }
            this.mostrar_preview_imagen(file);
            await this.subir_imagen(file);
        },

        mostrar_preview_imagen: function(file)
        {
            if(file && file.type.startsWith('image/'))
            {
                const reader = new FileReader();
                reader.onload = (e) =>
                {
                    this.preview_imagen = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        subir_imagen: async function(file)
        {
            const form_data = new FormData();
            form_data.append('myFile', file);
            const response = await axios.post(GLOBAL_APISERVER + '/private/cursos/recompensas/upload_imagen/', form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
            if(response.data.response === "success")
            {
                this.objeto_recompensa.IMAGEN = response.data.data.filename;
                toastr.success("Imagen subida correctamente");
            }
            else
            {
                toastr.error("Error al subir la imagen");
                this.preview_imagen = null;
            }
        },

        eliminar_imagen: function()
        {
            this.objeto_recompensa.IMAGEN = '';
            this.preview_imagen = null;
            document.getElementById('input-imagen').value = '';
        },

        guardar_documento: async function(event)
        {
            const file = event.target.files[0];
            if(!file)
            {
                return;
            }
            this.mostrar_preview_documento(file);
            await this.subir_documento(file);
        },

        mostrar_preview_documento: function(file)
        {
            if(file.type.startsWith('image/'))
            {
                const reader = new FileReader();
                reader.onload = (e) =>
                {
                    this.preview_documento = e.target.result;
                    this.tipo_documento = 'image';
                };
                reader.readAsDataURL(file);
            }
            else if(file.type === 'application/pdf')
            {
                this.preview_documento = 'pdf';
                this.nombre_documento = file.name;
                this.tipo_documento = 'pdf';
            }
        },

        subir_documento: async function(file)
        {
            const form_data = new FormData();
            form_data.append('myFile', file);
            const response = await axios.post(GLOBAL_APISERVER + '/private/cursos/recompensas/upload_archivo/', form_data, { headers: { 'Content-Type': 'multipart/form-data' } });
            if(response.data.response === "success")
            {
                this.objeto_recompensa.DOCUMENTO = response.data.data.filename;
                this.tipo_documento = response.data.data.type.startsWith('image/') ? 'image' : 'pdf';
                toastr.success("Archivo subido correctamente");
            }
            else
            {
                toastr.error("Error al subir el archivo");
                this.preview_documento = null;
                this.nombre_documento = '';
                this.tipo_documento = null;
            }
        },

        eliminar_documento: function()
        {
            this.objeto_recompensa.DOCUMENTO = '';
            this.preview_documento = null;
            this.nombre_documento = '';
            this.tipo_documento = null;
            document.getElementById('input-documento').value = '';
        },

        es_imagen_documento: function(preview)
        {
            return preview && preview !== 'pdf' && typeof preview === 'string' && preview.startsWith('http');
        },

        eliminar_recompensa: async function(recompensa)
        {
            const result = await Swal.fire(
            {
                title: '¿Estás seguro?',
                html: `¿Deseas archivar la recompensa "<strong>${recompensa.NOMBRE}</strong>"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            if(result.isConfirmed)
            {
                const response = await axios.delete(GLOBAL_APISERVER + '/private/cursos/recompensas/delete_recompensa/?id=' + recompensa.ID);
                if(response.data.response === 'success')
                {
                    Swal.fire(
                    {
                        title: '¡Excelente!',
                        html: '<strong>Recompensa eliminada correctamente</strong>',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    await this.get_all_recompensas();
                }
                else
                {
                    Swal.fire(
                    {
                        title: 'Error',
                        html: response.data.message || '<strong>Error al eliminar la recompensa</strong>',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        },

        inicializar_dropzone: function()
        {
            const dropzone = document.getElementById('dropzone-imagen');
            if(!dropzone) return;
            dropzone.addEventListener('dragover', (e) =>
            {
                e.preventDefault();
                dropzone.style.borderColor = '#007bff';
                dropzone.style.backgroundColor = '#f8f9fa';
            });
            dropzone.addEventListener('dragleave', (e) =>
            {
                e.preventDefault();
                dropzone.style.borderColor = '#c1c1c1';
                dropzone.style.backgroundColor = 'transparent';
            });
            dropzone.addEventListener('drop', (e) =>
            {
                e.preventDefault();
                dropzone.style.borderColor = '#c1c1c1';
                dropzone.style.backgroundColor = 'transparent';
                const files = e.dataTransfer.files;
                if(files.length > 0)
                {
                    const file = files[0];
                    if(file.type.startsWith('image/'))
                    {
                        this.mostrar_preview_imagen(file);
                        this.subir_imagen(file);
                    }
                    else
                    {
                        toastr.error("Por favor selecciona solo archivos de imagen");
                    }
                }
            });

            const dropzone_documento = document.getElementById('dropzone-documento');
            if(!dropzone_documento) return;
            dropzone_documento.addEventListener('dragover', (e) =>
            {
                e.preventDefault();
                dropzone_documento.style.borderColor = '#007bff';
                dropzone_documento.style.backgroundColor = '#f8f9fa';
            });
            dropzone_documento.addEventListener('dragleave', (e) =>
            {
                e.preventDefault();
                dropzone_documento.style.borderColor = '#c1c1c1';
                dropzone_documento.style.backgroundColor = 'transparent';
            });
            dropzone_documento.addEventListener('drop', (e) =>
            {
                e.preventDefault();
                dropzone_documento.style.borderColor = '#c1c1c1';
                dropzone_documento.style.backgroundColor = 'transparent';
                const files = e.dataTransfer.files;
                if(files.length > 0)
                {
                    const file = files[0];
                    if(file.type.startsWith('image/') || file.type === 'application/pdf')
                    {
                        this.mostrar_preview_documento(file);
                        this.subir_documento(file);
                    }
                    else
                    {
                        toastr.error("Por favor selecciona solo archivos de imagen o PDF");
                    }
                }
            });
        },

        ruta_a_imagen: function(nombre_imagen)
        {
            return GLOBAL_REPOSERVER + "/public/" + nombre_imagen;
        },

        guardar_objeto: async function()
        {
            if(this.objeto_recompensa.NOMBRE == null || this.objeto_recompensa.NOMBRE.trim() == '')
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>El nombre es obligatorio</strong>',
                    icon: 'error'
                });
                return;
            }
            if(this.objeto_recompensa.DESCRIPCION == null || this.objeto_recompensa.DESCRIPCION.trim() == '')
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>La descripción es obligatoria</strong>',
                    icon: 'error'
                });
                return;
            }
            if(this.objeto_recompensa.IMAGEN == null || this.objeto_recompensa.IMAGEN.trim() == '')
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>La imagen es obligatoria</strong>',
                    icon: 'error'
                });
                return;
            }
            let response = await axios.post(GLOBAL_APISERVER + '/private/cursos/recompensas/guardar_recompensa/', { objeto: this.objeto_recompensa, accion: this.accion_db })
            Swal.fire(
            {
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                confirmButtonText: 'OK'
            });
            if(response.data.response == "success")
            {
                setTimeout(() =>
                {
                    Swal.close();
                }, 1500);
            }
            this.modal.hide();
            this.get_all_recompensas()
        },

        descargar_recompensas: async function()
        {
            toastr.info("Generando archivo de exportación...");
            const download_url = `${GLOBAL_APISERVER}/private/cursos/recompensas/exportar_csv/`;
            await axios(
            {
                url: download_url,
                method: 'GET',
                responseType: 'blob',
            }).then((response) =>
            {
                const blob = new Blob([response.data],
                {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                const file_name = 'recompensas_' + new Date().toISOString().slice(0, 10) + '.csv';
                link.download = file_name;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(link.href);
                toastr.success("Archivo descargado correctamente");
            }).catch(error =>
            {
                toastr.error("No se pudo generar el archivo. Intenta nuevamente.");
            });
        }
    },
});
