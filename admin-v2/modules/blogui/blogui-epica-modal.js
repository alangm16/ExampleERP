axios.defaults.headers.common['token']  = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
window.app = new Vue({
  el: '#vue-content',
  data: {
    table: null,
    epicas: [],
    tituloModal: '',
    formEpica: {
      ID: null,
      TITULO: '',
      VERSION: '', 
      DESCRIPCION: '',
      FECHA_LIBERACION: '',
      VIDEO_URL: ''
    },
    formTipos: {
      titulo_epica: '',
      tipo_personalizado: '',
      descripcion_corta: '',
      fecha_publicacion: '',
      url_video: '',
      version: '',
      mostrar_modal: true,
      mostrar_correo: true
    },
    tiposAgregados: [],
    anuncioEditandoId: null
  },
  computed: {
  },
  mounted() {
    this.cargarEpicas();
  },
  methods: {
    cargarEpicas() {
      const th = this;
      axios.get(GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/todas')
        .then(resp => {
          th.epicas = Array.isArray(resp?.data?.data) ? resp.data.data : [];

          if (th.table) {
            try { th.table.destroy(); } catch(e){}
            $('#datatable-epicas tbody').empty();
          }

          th.table = $('#datatable-epicas').DataTable({
            pageLength: 50,
            dom: 'lrtip',
            lengthChange: false,
            responsive: true,
            searching: true,
            destroy: true,
            search: { search: $('#customSearch').val() },
            data: th.epicas,
            columns: [
              { data: 'ID' },
              { data: 'TITULO' },
              { data: 'VERSION' }, // NUEVO
              {
                data: 'FECHA_LIBERACION',
                render: function(data) {
                  if (!data || data.length < 10) return "No definida";
                  return data.substr(0,10).split('-').reverse().join('/');
                }
              },
              {
                data: 'ARCHIVADO',
                render: function(data) {
                  return (String(data) === "0")
                    ? `<strong><span class="label label-lg label-light-success label-inline">Activa</span></strong>`
                    : `<strong><span class="label label-lg label-light-danger label-inline">Archivada</span></strong>`;
                }
              },
              { data: null }
            ],
            language: { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json" },
            columnDefs: [{
              targets: -1,
              orderable: false,
              render: function(data, type, full) {
                return `
                  <div class="dropdown">
                    <button class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" type="button" data-toggle="dropdown">Opciones</button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item editar-epica" href="#" data-id="${full.ID}">
                        Editar
                      </a>
                      <a class="dropdown-item archivar-epica" href="#" data-id="${full.ID}" data-estado="${full.ARCHIVADO}">
                      ${String(full.ARCHIVADO) === '0' ? 'Archivar' : 'Restaurar'}
                      </a>
                    </div>
                  </div>
                `;
              }
            }]
          });
          $('#customSearch').off('keyup.epicas').on('keyup.epicas', function(){
            if (th.table) th.table.search(this.value).draw();
          });
          attachGlobalListeners();
        })
        .catch(() => {
          Swal.fire("Error", "No se pudieron cargar los datos.", "error");
        });
    },

    actualiza_tabla() {
      this.cargarEpicas();
    },


    async abrirModalCrear() {
      this.tituloModal = 'Crear Nueva Épica';
      this.formEpica = {
        ID: null,
        TITULO: '',
        DESCRIPCION: '',
        FECHA_LIBERACION: new Date().toISOString().slice(0,10),
        VIDEO_URL: '',
        VERSION: 'v0.0.0.1' 
      };
      
      try {

        const resp = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/ultima-version');
        if (resp?.data?.data?.siguiente_version) {
          this.formEpica.VERSION = resp.data.data.siguiente_version;
        }
      } catch (error) {
        console.error("Error al obtener la sugerencia de versión:", error);
      }
    },

    abrirModalEditar(id) {
      const epicaAEditar = this.epicas.find(e => String(e.ID) === String(id));
      
      // Verificar si es un anuncio o una épica
      if (epicaAEditar && epicaAEditar.TIPO_CONTENIDO === 'anuncio') {
          // Es un anuncio, abrir modal de anuncios y cerrar cualquier modal de épicas
          $('#modalEpicas').modal('hide'); // Cerrar modal de épicas si está abierto
          this.abrirModalEditarAnuncio(id);
      } else {
          // Es una épica, usar el modal normal y cerrar modal de anuncios
          $('#modalTipos').modal('hide'); // Cerrar modal de anuncios si está abierto
          this.tituloModal = 'Editar Épica';
          this.formEpica = { ...epicaAEditar };
          if (this.formEpica && this.formEpica.FECHA_LIBERACION) {
              this.formEpica.FECHA_LIBERACION = this.formEpica.FECHA_LIBERACION.slice(0,10);
          }
          $('#modalEpicas').modal('show');
      }
    },

    puedeAgregarTipo() {
      const validacionBasica = this.formTipos.tipo_personalizado && 
                              this.formTipos.descripcion_corta;
      
      if (this.anuncioEditandoId) {
          return validacionBasica;
      }
      
      const validacionCompleta = validacionBasica && 
                                (this.formTipos.mostrar_modal || this.formTipos.mostrar_correo);
      
      return validacionCompleta;
    },

    async abrirModalEditarAnuncio(id) {
      const anuncioAEditar = this.epicas.find(e => String(e.ID) === String(id));
      
      if (!anuncioAEditar) {
          Swal.fire('Error', 'No se encontró el anuncio a editar.', 'error');
          return;
      }
  
      let tipos = [];
      try {
          tipos = JSON.parse(anuncioAEditar.TIPOS || '[]');
      } catch (error) {
          console.error('Error al parsear tipos:', error);
          tipos = [];
      }
  
      this.formTipos = {
          titulo_epica: anuncioAEditar.TITULO || '',
          tipo_personalizado: '',
          descripcion_corta: '',
          fecha_publicacion: anuncioAEditar.FECHA_LIBERACION ? anuncioAEditar.FECHA_LIBERACION.slice(0,10) : new Date().toISOString().slice(0,10),
          url_video: anuncioAEditar.VIDEO_URL || '',
          version: anuncioAEditar.VERSION || 'v0.0.0.1',
          mostrar_modal: anuncioAEditar.MOSTRAR_MODAL == 1,
          mostrar_correo: false
      };
  
      this.tiposAgregados = tipos.map(tipo => ({
          titulo_epica: anuncioAEditar.TITULO,
          emoji_tipo: tipo.emoji_tipo || '📢',
          tipo_personalizado: tipo.tipo_personalizado ? tipo.tipo_personalizado.replace(/^[^\w\s]+/, '').trim() : '',
          descripcion_corta: tipo.descripcion_corta || '',
          fecha_publicacion: this.formTipos.fecha_publicacion,
          url_video: this.formTipos.url_video,
          version: this.formTipos.version,
          mostrar_modal: this.formTipos.mostrar_modal,
          mostrar_correo: this.formTipos.mostrar_correo
      }));
  
      this.anuncioEditandoId = id;
      this.tituloModalTipos = 'Editar Anuncio';
      
      this.$nextTick(() => {
          $('#modalTipos').modal('show');
      });
    },

    guardarEpica() {
        if (!this.formEpica.TITULO || !this.formEpica.DESCRIPCION || !this.formEpica.FECHA_LIBERACION || !this.formEpica.VIDEO_URL || !this.formEpica.VERSION) {
          Swal.fire('Campos incompletos', 'Todos los campos, incluyendo la versión, son obligatorios.', 'warning');
          return;
        }
        const versionRegex = /^v\d+\.\d+\.\d+\.\d+$/;

        if (!versionRegex.test(this.formEpica.VERSION)) {
          Swal.fire('Formato incorrecto', 'El formato de la versión debe ser v0.0.0.0 (ej: v1.2.3.4)', 'warning');
          return;
        }
        
        const esEdicion = !!this.formEpica.ID;
        const url    = esEdicion
          ? GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/actualizar'
          : GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/crear';
        const metodo = esEdicion ? 'put' : 'post';
        const payload = {
          ID: this.formEpica.ID ? Number(this.formEpica.ID) : null,
          TITULO: this.formEpica.TITULO,
          VERSION: this.formEpica.VERSION, // NUEVO
          DESCRIPCION: this.formEpica.DESCRIPCION,
          FECHA_LIBERACION: this.formEpica.FECHA_LIBERACION,
          MOSTRAR_MODAL: 1,
          VIDEO_URL: this.formEpica.VIDEO_URL
        };

        axios[metodo](url, payload)
          .then(() => {
            Swal.fire(esEdicion ? '¡Actualizado!' : '¡Creado!', 'La épica ha sido guardada.', 'success');
            $('#modalEpicas').modal('hide');
            this.actualiza_tabla();
          })
          .catch(error => {
            Swal.fire('Error', (error?.response?.data?.message || 'No se pudo guardar la épica.'), 'error');
          });
    },

    archivarEpica(id, estadoActual) {
      const estadoNumerico = parseInt(estadoActual, 10);
      const nuevoEstado    = (estadoNumerico === 0 ? 1 : 0);
      const accionTexto    = (nuevoEstado === 1 ? 'archivar' : 'restaurar');

      Swal.fire({
        title: `¿Seguro que quieres ${accionTexto} esta épica?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: `Sí, ${accionTexto}`,
        cancelButtonText: 'No, cancelar'
      }).then(result => {
        if (result.isConfirmed) {
          axios.put(GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/archivar', {
            ID: Number(id),
            ARCHIVADO: Number(nuevoEstado)
          })
          .then(() => {
            Swal.fire('¡Éxito!', 'La épica ha sido actualizada.', 'success');
            this.actualiza_tabla();
          })
          .catch(error => {
            Swal.fire('Error', (error?.response?.data?.message || 'No se pudo completar la operación.'), 'error');
          });
        }
      });
    },
    // Nuevos métodos para el modal de tipos
    async abrirModalTipos() {
      this.formTipos = {
          titulo_epica: '',
          tipo_personalizado: '',
          descripcion_corta: '',
          fecha_publicacion: new Date().toISOString().slice(0,10),
          url_video: '',
          version: 'v0.0.0.1',
          mostrar_modal: true,
          mostrar_correo: false
      };
      this.tiposAgregados = [];
      this.anuncioEditandoId = null;
      
      try {
          const resp = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/ultima-version');
          if (resp?.data?.data?.siguiente_version) {
              this.formTipos.version = resp.data.data.siguiente_version;
          }
      } catch (error) {
          console.error("Error al obtener la sugerencia de versión:", error);
      }
  },

    agregarTipo() {
      if (!this.puedeAgregarTipo()) {
          return;
      }
      const emojiYTexto = this.formTipos.tipo_personalizado;
      const emoji = emojiYTexto.split(' ')[0] || '📢';
      const textoLimpio = emojiYTexto.replace(/^[^\w\s]+/, '').trim();
      
      const nuevoTipo = {
          titulo_epica: this.formTipos.titulo_epica,
          emoji_tipo: emoji,
          tipo_personalizado: textoLimpio, // Solo el texto, sin emoji
          descripcion_corta: this.formTipos.descripcion_corta,
          fecha_publicacion: this.formTipos.fecha_publicacion,
          url_video: this.formTipos.url_video,
          version: this.formTipos.version,
          mostrar_modal: this.formTipos.mostrar_modal,
          mostrar_correo: this.formTipos.mostrar_correo
      };

      this.tiposAgregados.push(nuevoTipo);

      this.formTipos.tipo_personalizado = '';
      this.formTipos.descripcion_corta = '';

      toastr.success('Tipo agregado correctamente');
    },

    quitarTipo(index) {
        this.tiposAgregados.splice(index, 1);
        toastr.info('Tipo eliminado');
    },

    async guardarTipos() {
      if (this.tiposAgregados.length === 0) {
          Swal.fire('Sin tipos', 'Debes agregar al menos un tipo antes de guardar.', 'warning');
          return;
      }
  
      const versionRegex = /^v\d+\.\d+\.\d+\.\d+$/;
      if (!versionRegex.test(this.formTipos.version)) {
          Swal.fire('Formato incorrecto', 'El formato de la versión debe ser v0.0.0.0 (ej: v1.2.3.4)', 'warning');
          return;
      }
  
      if (!this.formTipos.mostrar_modal && !this.formTipos.mostrar_correo) {
          Swal.fire('Selección requerida', 'Debes seleccionar al menos una opción: Modal o Correo.', 'warning');
          return;
      }
  
      try {
          const payload = {
              tipos: this.tiposAgregados,
              fecha_creacion: new Date().toISOString(),
              mostrar_correo: this.formTipos.mostrar_correo,
              mostrar_modal: this.formTipos.mostrar_modal
          };
  
          // Mostrar confirmación antes de enviar
          let mensajeConfirmacion = '';
          if (this.formTipos.mostrar_modal && this.formTipos.mostrar_correo) {
              mensajeConfirmacion = 'Se enviarán <strong>correos</strong> y se mostrará el <strong>modal</strong> a todos los usuarios verificados:';
          } else if (this.formTipos.mostrar_correo) {
              mensajeConfirmacion = 'Se enviarán <strong>correos</strong> a todos los usuarios verificados:';
          } else if (this.formTipos.mostrar_modal) {
              mensajeConfirmacion = 'Se mostrará el <strong>modal</strong> a todos los usuarios verificados:';
          }
  
          Swal.fire({
              title: this.anuncioEditandoId ? '¿Actualizar el anuncio?' : '¿Proceder con el envío?',
              html: `${mensajeConfirmacion}<br><br>
                     <strong>${this.tiposAgregados.length}</strong> anuncio(s):<br><br>
                     ${this.tiposAgregados.map(tipo => `• ${tipo.emoji_tipo} ${tipo.tipo_personalizado}: ${tipo.titulo_epica}`).join('<br>')}`,
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: this.anuncioEditandoId ? 'Sí, actualizar' : 'Sí, proceder',
              cancelButtonText: 'Cancelar'
          }).then(async (result) => {
              if (result.isConfirmed) {
                  Swal.fire({
                      title: 'Procesando...',
                      text: this.anuncioEditandoId ? 'Actualizando anuncio...' : 'Por favor espera mientras se procesan los anuncios',
                      allowOutsideClick: false,
                      didOpen: () => {
                          Swal.showLoading()
                      }
                  });
  
                  let correoEnviado = false;
                  let modalCreado = false;
  
                  try {
                      if (this.anuncioEditandoId) {
                          // Actualizar anuncio existente
                          await this.actualizarAnuncioEnActualizaciones();
                      } else {
                          // Crear nuevo anuncio
                          await this.crearAnuncioEnActualizaciones();
                      }
                      modalCreado = true;
                  } catch (error) {
                      console.error('Error al procesar anuncio:', error);
                  }
  
                  if (this.formTipos.mostrar_correo && !this.anuncioEditandoId) {
                      try {
                          const response = await axios.post(GLOBAL_APISERVER + '/private/custom-blogui/usuarios/verificados/enviar-anuncios-personalizados', payload);
                          if (response.data.response === 'success') {
                              correoEnviado = true;
                          }
                      } catch (error) {
                          console.error('Error al enviar correos:', error);
                      }
                  }
  
                  Swal.close();
  
                  let mensajeExito = '';
                  if (this.anuncioEditandoId) {
                      mensajeExito = 'El anuncio ha sido actualizado correctamente.';
                  } else if (correoEnviado && modalCreado) {
                      mensajeExito = 'Los anuncios han sido enviados por correo y se mostrarán en el modal.';
                  } else if (correoEnviado) {
                      mensajeExito = 'Los anuncios han sido enviados por correo.';
                  } else if (modalCreado) {
                      mensajeExito = 'Los anuncios se mostrarán en el modal.';
                  }
  
                  Swal.fire('¡Éxito!', mensajeExito, 'success');
                  this.actualiza_tabla();
                  $('#modalTipos').modal('hide');
                  this.tiposAgregados = [];
                  this.anuncioEditandoId = null; 
              }
          });
  
      } catch (error) {
          console.error('Error al procesar anuncios:', error);
          Swal.close();
          Swal.fire('Error', 'Ocurrió un error al procesar los anuncios.', 'error');
      }
  },
    async actualizarAnuncioEnActualizaciones() {
      try {
          const tiposActualizados = this.tiposAgregados.map(tipo => ({
              ...tipo,
              titulo_epica: this.formTipos.titulo_epica
          }));

          const payloadAnuncio = {
              ID: this.anuncioEditandoId,
              TITULO: this.formTipos.titulo_epica,
              DESCRIPCION: "Te compartimos las últimas novedades de Blogui:",
              TIPOS: JSON.stringify(tiposActualizados),
              VIDEO_URL: this.formTipos.url_video || "",
              VERSION: this.formTipos.version,
              FECHA_LIBERACION: this.formTipos.fecha_publicacion,
              TIPO_CONTENIDO: "anuncio",
              MOSTRAR_MODAL: this.formTipos.mostrar_modal ? 1 : 0
          };

          await axios.put(GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/actualizar', payloadAnuncio);
      } catch (error) {
          console.error('Error al actualizar anuncio:', error);
          throw error;
      }
    },

    async crearAnuncioEnActualizaciones() {
      try {
        const payloadAnuncio = {
          TITULO: this.formTipos.titulo_epica,
          DESCRIPCION: "Te compartimos las últimas novedades de Blogui:",
          TIPOS: JSON.stringify(this.tiposAgregados),
          VIDEO_URL: this.formTipos.url_video || "",
          VERSION: this.formTipos.version,
          FECHA_LIBERACION: this.formTipos.fecha_publicacion,
          TIPO_CONTENIDO: "anuncio",
          MOSTRAR_MODAL: this.formTipos.mostrar_modal ? 1 : 0
        };

        await axios.post(GLOBAL_APISERVER + '/private/custom-blogui/actualizaciones/crear', payloadAnuncio);
      } catch (error) {
        console.error('Error al crear anuncio:', error);
      }
    }
  
  }
});
function attachGlobalListeners() {
  $(document)
    .off('click.epicas-archivar')
    .on('click.epicas-archivar', '.archivar-epica', function(e) {
      e.preventDefault(); e.stopPropagation();
      const id = this.getAttribute('data-id');
      const estado = this.getAttribute('data-estado');
      if (window.app && typeof window.app.archivarEpica === 'function') {
        window.app.archivarEpica(id, estado);
      }
      return false;
    });

  $(document)
    .off('click.epicas-editar')
    .on('click.epicas-editar', '.editar-epica', function(e) {
      e.preventDefault(); e.stopPropagation();
      const id = this.getAttribute('data-id');
      if (window.app && typeof window.app.abrirModalEditar === 'function') {
        window.app.abrirModalEditar(id);
      }
      return false;
    });
}
$(document).off('click.epicas-crear').on('click.epicas-crear', '#btn-crear-epica', function(e){
  e.preventDefault();
  if (window.app && typeof app.abrirModalCrear === 'function') {
    app.abrirModalCrear();
    $('#modalEpicas').modal('show');
  }
  return false;
});

$(document).off('click.tipos-crear').on('click.tipos-crear', '#btn-crear-tipos', function(e){
  e.preventDefault();
  if (window.app && typeof app.abrirModalTipos === 'function') {
    app.abrirModalTipos();
    $('#modalTipos').modal('show');
  }
  return false;
});