axios.defaults.headers.common['token']  = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

window.app = new Vue({
  el: '#vue-faq',
  data: {
    tituloModal: '',
    formPregunta: {
      ID: null,
      ORDEN: '',
      PREGUNTA: '',
      RESPUESTA: '',
      LINK_EXTERNO: ''
    },
    preguntas: [],
    filtro: 'active',  
    searchQuery: ''    
  },

  computed: {
    preguntasOrdenadas() {
      return [...this.preguntas].sort((a, b) => Number(a.ORDEN || 999999) - Number(b.ORDEN || 999999));
    },

    preguntasActivas() {
      return this.preguntasOrdenadas.filter(p => Number(p.ARCHIVADO || 0) === 0);
    },

    preguntasArchivadas() {
      return this.preguntasOrdenadas.filter(p => Number(p.ARCHIVADO || 0) === 1);
    },

    preguntasFiltradas() {
      const base =
        this.filtro === 'active'   ? this.preguntasActivas :
        this.filtro === 'archived' ? this.preguntasArchivadas :
                                     this.preguntasOrdenadas;

      const q = (this.searchQuery || '').trim().toLowerCase();
      if (!q) return base;

      return base.filter(p => {
        const titulo = String(p.PREGUNTA || '').toLowerCase();
        const resp   = String(p.RESPUESTA || '').toLowerCase();
        const link   = String(p.LINK_EXTERNO || '').toLowerCase();
        return titulo.includes(q) || resp.includes(q) || link.includes(q);
      });
    }
  },

  mounted() {
    this.cargarPreguntas();
  },

  methods: {
    setFiltro(nuevo) {
      this.filtro = nuevo; 
    },

    normalizarLink(link) {
      if (!link) return null;
      if (!/^https?:\/\//i.test(link)) return 'https://' + link;
      return link;
    },

    async cargarPreguntas() {
      try {
        const res = await axios.get(GLOBAL_APISERVER + '/private/custom-blogui/allfaqs/');
        if (res.data.success) this.preguntas = res.data.data; 
      } catch (err) {
        console.error("Error cargando FAQs:", err);
      }
    },

    getSiguienteOrden() {
      const activas = this.preguntas.filter(p => Number(p.ARCHIVADO || 0) === 0);
      if (activas.length === 0) return 1;
      const max = Math.max(...activas.map(p => Number(p.ORDEN) || 0));
      return (isNaN(max) ? 0 : max) + 1;
    },

    abrirModalCrear() {
      this.tituloModal = 'Crear Nueva Pregunta';
      this.formPregunta = { 
        ID: null, 
        ORDEN: this.getSiguienteOrden(), 
        PREGUNTA: '', 
        RESPUESTA: '', 
        LINK_EXTERNO: '' 
      };
      $('#modalPreguntas').modal('show');
    },

    abrirModalEditar(id) {
      this.tituloModal = 'Editar Pregunta';
      const encontrada = this.preguntas.find(p => p.ID == id);
      if (encontrada) this.formPregunta = { ...encontrada };
      $('#modalPreguntas').modal('show');
    },

    async updateOrdenEnBD(p, nuevoOrden) {
      const payload = {
        ID: Number(p.ID),
        ORDEN: Number(nuevoOrden),
        PREGUNTA: p.PREGUNTA,
        RESPUESTA: p.RESPUESTA,
        LINK_EXTERNO: p.LINK_EXTERNO || null
      };
      await axios.put(GLOBAL_APISERVER + '/private/custom-blogui/faqs/actualizar', payload);
    },

    async ajustarOrdenCrear(nuevoOrden) {
      const afectadas = this.preguntas
        .filter(p => Number(p.ARCHIVADO || 0) === 0 && Number(p.ORDEN) >= Number(nuevoOrden))
        .sort((a, b) => Number(b.ORDEN) - Number(a.ORDEN));

      for (const p of afectadas) {
        const nuevo = Number(p.ORDEN) + 1;
        await this.updateOrdenEnBD(p, nuevo);
        p.ORDEN = nuevo;
      }
    },

    async ajustarOrdenEditar(id, nuevoOrden) {
      const actual = this.preguntas.find(p => p.ID == id);
      if (!actual) return;

      if (Number(actual.ARCHIVADO || 0) === 1) {
        await this.updateOrdenEnBD(actual, Number(nuevoOrden));
        actual.ORDEN = Number(nuevoOrden);
        return;
      }

      const oldOrden = Number(actual.ORDEN);
      const target = Number(nuevoOrden);
      if (target === oldOrden) return;

      if (target < oldOrden) {
        const afectadas = this.preguntas
          .filter(p => Number(p.ARCHIVADO || 0) === 0 && p.ID != id)
          .filter(p => {
            const o = Number(p.ORDEN);
            return o >= target && o < oldOrden;
          })
          .sort((a, b) => Number(b.ORDEN) - Number(a.ORDEN)); 

        for (const p of afectadas) {
          const nuevo = Number(p.ORDEN) + 1;
          await this.updateOrdenEnBD(p, nuevo);
          p.ORDEN = nuevo;
        }
      } else {
        const afectadas = this.preguntas
          .filter(p => Number(p.ARCHIVADO || 0) === 0 && p.ID != id)
          .filter(p => {
            const o = Number(p.ORDEN);
            return o > oldOrden && o <= target;
          })
          .sort((a, b) => Number(a.ORDEN) - Number(b.ORDEN)); 

        for (const p of afectadas) {
          const nuevo = Number(p.ORDEN) - 1;
          await this.updateOrdenEnBD(p, nuevo);
          p.ORDEN = nuevo;
        }
      }

      await this.updateOrdenEnBD(actual, target);
      actual.ORDEN = target;
    },

    async compactarOrdenDespuesDeArchivar(ordenArchivado) {
      const afectadas = this.preguntas
        .filter(p => Number(p.ARCHIVADO || 0) === 0 && Number(p.ORDEN) > Number(ordenArchivado))
        .sort((a, b) => Number(a.ORDEN) - Number(b.ORDEN)); 

      for (const p of afectadas) {
        const nuevo = Number(p.ORDEN) - 1;
        await this.updateOrdenEnBD(p, nuevo);
        p.ORDEN = nuevo;
      }
    },

    // ... existing code ...

    async guardarPregunta() {
      if (!this.formPregunta.ORDEN || !this.formPregunta.PREGUNTA || !this.formPregunta.RESPUESTA) {
          Swal.fire('Campos incompletos', 'ORDEN, PREGUNTA y RESPUESTA son obligatorios.', 'warning');
          return;
      }

      const esEdicion = !!this.formPregunta.ID;
      const targetOrden = Number(this.formPregunta.ORDEN);

      try {
          if (!esEdicion) {
              await this.ajustarOrdenCrear(targetOrden);

              const crearPayload = {
                  ORDEN: targetOrden,
                  PREGUNTA: this.formPregunta.PREGUNTA,
                  RESPUESTA: this.formPregunta.RESPUESTA,
                  LINK_EXTERNO: this.normalizarLink(this.formPregunta.LINK_EXTERNO)
              };
              const resp = await axios.post(GLOBAL_APISERVER + '/private/custom-blogui/faqs/crear', crearPayload);
              if (!resp.data.success) throw new Error(resp.data.message);

          } else {
              const id = Number(this.formPregunta.ID);
              await this.ajustarOrdenEditar(id, targetOrden);

              const actualizarPayload = {
                  ID: id,
                  ORDEN: targetOrden,
                  PREGUNTA: this.formPregunta.PREGUNTA,
                  RESPUESTA: this.formPregunta.RESPUESTA,
                  LINK_EXTERNO: this.normalizarLink(this.formPregunta.LINK_EXTERNO)
              };
              const resp = await axios.put(GLOBAL_APISERVER + '/private/custom-blogui/faqs/actualizar', actualizarPayload);
              if (!resp.data.success) throw new Error(resp.data.message);
          }

          Swal.fire('¡Éxito!', 'Cambios guardados correctamente.', 'success');
          await this.cargarPreguntas();
          $('#modalPreguntas').modal('hide');

      } catch (err) {
          Swal.fire('Error', err.message || 'No se pudo guardar la pregunta', 'error');
      }
    },

    // ... existing code ...

    eliminarPregunta(id) {
      Swal.fire({
        title: "¿Deseas archivar esta pregunta?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, archivar",
        cancelButtonText: "Cancelar"
      }).then(async result => {
        if (result.isConfirmed) {
          try {
            const p = this.preguntas.find(x => x.ID == id);
            if (!p) throw new Error("No se encontró la pregunta a archivar.");
            const ordenArchivado = Number(p.ORDEN);

            const url = GLOBAL_APISERVER + '/private/custom-blogui/faqs/archivar';
            const resp = await axios.put(url, { ID: Number(id) });
            if (!resp.data.success) throw new Error(resp.data.message);

            p.ARCHIVADO = 1;

            await this.compactarOrdenDespuesDeArchivar(ordenArchivado);

            Swal.fire("Archivado", resp.data.message || "Pregunta archivada exitosamente.", "success");
            await this.cargarPreguntas();

          } catch (err) {
            console.error(err);
            Swal.fire("Error", err.message || "No se pudo archivar la pregunta", "error");
          }
        }
      });
    }
  }
});

$(document).off('click.faqs-crear').on('click.faqs-crear', '#btn-crear-pregunta', function(e){
  e.preventDefault();
  if (window.app) window.app.abrirModalCrear();
});

$(document).off('click.faqs-editar').on('click.faqs-editar', '.editar-pregunta', function(e){
  e.preventDefault();
  const id = $(this).data('id');
  if (window.app) window.app.abrirModalEditar(id);
});

$(document).off('click.faqs-eliminar').on('click.faqs-eliminar', '.eliminar-pregunta', function(e){
  e.preventDefault();
  const id = $(this).data('id');
  if (window.app) window.app.eliminarPregunta(id);
});

$(document).off('input.faqs-search').on('input.faqs-search', '#customSearch', function() {
  if (window.app) window.app.searchQuery = this.value;
});
