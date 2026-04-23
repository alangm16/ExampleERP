axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
  el: '#vue-content',
  data: {
    empresas: [],
    selectedEmpresa: null,
    empresa_id: '',
    nameEmpresa: '',

    usuarios: [],
    selectedUsuario: null,
    usuario_id: '',
    nombreUsuario: '',

    selectedDates: {
      start: null,
      end: null,
      rango: null
    },

    totalClics: '',

    estadisticas: {
      views: 0,
      visits: 0,
      totalVistasEmp: 0,
      nuevosUsuarios: 0,
      totalVistasUsuario: 0,
      //Graficas de la vista GENERAL
      usuariosPorEmpresa: {
        series: [],
        labels: [],
        chartID: "chart_usuarios_by_empresa",
        chartEl: null
      },
      usuariosMasVisitasGeneral: {
        series: [],
        labels: [],
        chartID: "chart_usuarios_mas_visitas_general",
        chartEl: null
      },
      empresasMasVisitasGeneral: {
        series: [],
        labels: [],
        chartID: "chart_empresas_usuarios_mas_visitas_general",
        chartEl: null
      },
      //Graficas de la vista EMPRESARIAL
      empresas: {
        series: [0],
        labels: ["Vistas Totales"],
        chartID: "chart_empresas",
        chartEl: null
      },
      visitasEmpresaRango: {
        series: [0],
        labels: ["Visitas"],
        chartID: "chart_visitas_empresa_rango",
        chartEl: null
      },
      usuariosNuevos: {
        series: [0, 0],
        labels: ["nuevos", "anteriores"],
        chartID: "chart_usuarios_nuevos",
        chartEl: null
      },
      usuariosNuevosEmpresa: {
        series: [0, 0],
        labels: ["nuevos", "anteriores"],
        chartID: "chart_usuarios_nuevos_empresa",
        chartEl: null
      },
      topUsuarios: {
        series: [],
        labels: ["Visitas"],
        chartID: "chart_topusuarios",
        chartEl: null
      },
      //Graficas de la vista USUARIOS
      vistas: {
        series: [0, 0],
        labels: ["Visitas", "Views"],
        chartID: "chart_usuarios_perfil",
        chartEl: null
      },
      mosaicos: {
        series: [],
        labels: [],
        chartID: "chart_mosaicos",
        chartEl: null
      },
      visitasRango: {
        series: [0],
        labels: ["Visitas a Perfil"],
        chartID: "chart_visitas_rango",
        chartEl: null
      },
    },
    fechasSeleccionadas: false,
    mostrarGraficas: false, // Mostrar siempre las gráficas de vistas y clics
    buscadorOff: true,
    buscadorEmpresaOff: true,
  },

  watch: {
    selectedEmpresa(newVal, oldVal) {
      if (newVal) {
        this.getUsuariosEmpresa();
        this.getEstadisticasEmpresas(newVal);
        this.getVisitasEmpresaByDateRange();
        this.getEstadisticasNuevosUsuariosByDateRange();
        this.getTopUsuarios();
      }
      if (!newVal && oldVal) {
        this.getEstadisticasEmpresas();
        this.getVisitasEmpresaByDateRange()
      }
    },
    selectedUsuario(newVal) {
      this.filtrar();
      this.getVisitasByDateRange()
    },
    selectedDates: {
      handler(newVal) {
        this.filtrar();
        if (newVal.start && newVal.end) {
          this.fechasSeleccionadas = true; // Marcar como fechas seleccionadas
          this.getEstadisticasNuevosUsuariosByDateRange();
          this.getVisitasEmpresaByDateRange()
          this.getEstadisticasNuevosUsuarios()
        } else {
          this.fechasSeleccionadas = false; // Resetear la bandera si no hay fechas válidas
        }
      },
      deep: true // Esto permite observar cambios en las propiedades internas de selectedDates
    }
  },

  mounted: async function () {
    await this.getEmpresas();
    await this.getTopUsuariosGeneral();
    await this.getTopEmpresasGeneral();
    await this.getUsuariosPorEmpresa();
    await this.getEstadisticasEmpresas();
    await this.getEstadisticasNuevosUsuarios();
    await this.getVisitasEmpresaByDateRange()
    //Buscardor dentro de select
    this.init_daterange();
    let stats = [this.estadisticas.usuariosNuevos || this.estadisticas.usuariosNuevosEmpresa];
    for (const elemento of stats) {
      //console.log(elemento);
      let options = {
        series: elemento.series,
        labels: elemento.labels,
        chart: { type: 'donut' },
        legend: {
          position: 'bottom'
        }
      };

      elemento.chartEl = new ApexCharts(document.querySelector(`#${elemento.chartID}`), options);
      elemento.chartEl.render();
    }

    this.$nextTick(() => {
      $('#empresa-select').select2({
        placeholder: 'Elige una empresa',
        allowClear: true
      });
      $('#empresa-select').on('change', (e) => {
        this.selectedEmpresa = e.target.value;
        this.selectedEmpresa = selectedValue ? selectedValue : null;
      });

      $('#usuario-select').select2({
        placeholder: 'Elige un usuario',
        allowClear: true
      });
      $('#usuario-select').on('change', (e) => {
        this.selectedUsuario = e.target.value;
      });
    });
  },
  methods: {
    async getEmpresas() {
      try {
        const respEmpresa = await axios.get(GLOBAL_APISERVER + '/private/buzzmexico/empresas/');
        let empresas = respEmpresa.data.data;
        this.empresas = empresas;
      } catch (error) {
        console.error("Error empresas:", error);
      }
    },
    async getUsuariosEmpresa() {
      try {
        const respUsuariosEmpresa = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/empresa/?empresa_id=${this.selectedEmpresa}`);
        let usuarios = respUsuariosEmpresa.data.data;
        this.usuarios = usuarios;
      } catch (error) {
        console.error("Error usuarios:", error);
      }
    },
    //Estadisticas vista GENERAL
    async getUsuariosPorEmpresa() {
      try {
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/cantidad_por_empresa/`);
        console.log("DAYAN", response);
        if (response.data) {
          let data = response.data;
          let series = data.map(item => item.cantidad_usuarios);
          let labels = data.map(item => item.NOMBRE);
          this.estadisticas.usuariosPorEmpresa.series = series;
          this.estadisticas.usuariosPorEmpresa.labels = labels;
          const chartContainer = document.querySelector(`#${this.estadisticas.usuariosPorEmpresa.chartID}`);
          if (!chartContainer) {
            console.error('Elemento DOM no encontrado:', this.estadisticas.usuariosPorEmpresa.chartID);
            return;
          }
          if (this.estadisticas.usuariosPorEmpresa.chartEl) {
            this.estadisticas.usuariosPorEmpresa.chartEl.updateSeries([{ data: series }]);
          } else {
            // Opciones personalizadas para el gráfico de barras horizontal
            let options = {
              series: [{
                name: 'Usuarios',
                data: series
              }],
              chart: {
                type: 'bar',
                height: 'auto',
                stacked: false,
                toolbar: {
                  show: false
                }
              },
              plotOptions: {
                bar: {
                  horizontal: true,
                  columnWidth: '50%',
                  endingShape: 'rounded'
                },
              },
              dataLabels: {
                enabled: true
              },
              colors: ['#008FFB'],
              xaxis: {
                categories: labels,
                labels: {
                  style: {
                    fontSize: '14px'
                  }
                }
              },
              legend: {
                show: true,
                position: 'top',
                horizontalAlign: 'center',
                fontSize: '16px',
                markers: {
                  width: 12,
                  height: 12,
                  radius: 5
                },
                itemMargin: {
                  horizontal: 10,
                  vertical: 5
                }
              }
            };
            this.estadisticas.usuariosPorEmpresa.chartEl = new ApexCharts(chartContainer, options);
            this.estadisticas.usuariosPorEmpresa.chartEl.render();
          }
        } else {
          console.error("Error en la respuesta del servidor:", response.data.message);
        }
      } catch (error) {
        console.error("Error en la solicitud de usuarios por empresa:", error);
      }
    },
    async getTopUsuariosGeneral() {
      const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/masvisitas/general/`);
      let topUsuariosGeneral = response.data.map(item => ({
        NOMBRE: item.NOMBRE,
        visitas: item.visitas,
        nombre_empresa: item.nombre_empresa
      }));
      this.estadisticas.usuariosMasVisitasGeneral.series = topUsuariosGeneral.map(item => item.visitas);
      this.estadisticas.usuariosMasVisitasGeneral.labels = topUsuariosGeneral.map(item => item.NOMBRE);
      this.generarGrafica(this.estadisticas.usuariosMasVisitasGeneral);
    },
    
    async getTopEmpresasGeneral() {
      const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/empresas/masvisitas/`);
      let topUsuariosEmpresasGeneral = response.data.map(item => ({
        nombre_empresa: item.nombre_empresa,
        total_visitas: item.total_visitas,
      }));

      this.estadisticas.empresasMasVisitasGeneral.series = topUsuariosEmpresasGeneral.map(item => item.total_visitas);
      this.estadisticas.empresasMasVisitasGeneral.labels = topUsuariosEmpresasGeneral.map(item => item.nombre_empresa);

      this.generarGrafica(this.estadisticas.empresasMasVisitasGeneral);

    },

    //Estadisticas vista EMPRESAS
    async getEstadisticasEmpresas(idEmpresa = null) {
      try {
        let respEmpresaStats;
        let empresaNombre = null;

        if (idEmpresa) {
          respEmpresaStats = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/visits/suma/?empresa_id=${idEmpresa}`);
          const respEmpresaId = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/empresaid/?empresa_id=${idEmpresa}`);
          empresaNombre = respEmpresaId.data.data[0].NOMBRE;
          this.nameEmpresa = empresaNombre;
        } else {
          respEmpresaStats = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/estadisticas_by_empresa/`);
        }

        console.log("Response from getEstadisticasEmpresas:", respEmpresaStats);

        if (respEmpresaStats.data) {
          const empresaStats = respEmpresaStats.data;

          // Update statistics
          this.estadisticas.views = empresaStats.VISTAS_TOTALES;
          this.estadisticas.empresas.series = [empresaStats.VISTAS_TOTALES];
          this.estadisticas.empresas.labels = ["Vistas Totales"];
          this.estadisticas.totalVistasEmp = empresaStats.VISTAS_TOTALES;

          // Generate chart
          this.generarGrafica(this.estadisticas.empresas);
        } else {
          console.error("Invalid response format:", respEmpresaStats);
        }
      } catch (error) {
        console.error("Error estadísticas:", error);
      }
    },

    async getEstadisticasNuevosUsuarios() {
      try {
        const { start, end } = this.selectedDates;
        console.log(`Consultando estadísticas por rango de fecha: start=${start.format('YYYY-MM-DD')}, end=${end.format('YYYY-MM-DD')}`);
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/nuevosgeneral/rango/?start_date=${start.format('YYYY-MM-DD')}&end_date=${end.format('YYYY-MM-DD')}`);
        if (response.data) {
          let stats = response.data;
          console.log('Estadísticas por rango de fecha:', stats);
          // Actualizar series de gráficos con los datos recibidos
          this.estadisticas.usuariosNuevos.series = [stats.TOTAL_USUARIOS_NUEVOS, stats.TOTAL_USUARIOS - stats.TOTAL_USUARIOS_NUEVOS];
          // Renderizar o actualizar gráfico
          if (this.estadisticas.usuariosNuevos.chartEl) {
            this.estadisticas.usuariosNuevos.chartEl.updateSeries(this.estadisticas.usuariosNuevos.series);
          } else {
            let options = {
              series: this.estadisticas.usuariosNuevos.series,
              labels: this.estadisticas.usuariosNuevos.labels,
              chart: { type: 'donut' },
              legend: { position: 'bottom' }
            };
            this.estadisticas.usuariosNuevos.chartEl = new ApexCharts(document.querySelector(`#${this.estadisticas.usuariosNuevos.chartID}`), options);
            this.estadisticas.usuariosNuevos.chartEl.render();
          }
        } else {
          console.error("Error en la respuesta del servidor:", response.data.message);
        }
      } catch (error) {
        console.error("Error en la solicitud de estadísticas de nuevos usuarios por rango de fecha:", error);
      }
    },
    async getEstadisticasNuevosUsuariosByDateRange() {
      try {
        const { start, end } = this.selectedDates;
        console.log(`Consultando estadísticas por rango de fecha: start=${start.format('YYYY-MM-DD')}, end=${end.format('YYYY-MM-DD')}`);
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuariosnuevosrango/?empresa_id=${this.selectedEmpresa}&start_date=${start.format('YYYY-MM-DD')}&end_date=${end.format('YYYY-MM-DD')}`);

        if (response.data) {
          let stats = response.data;
          console.log('Estadísticas por rango de fecha:', stats);

          // Actualizar series de gráficos con los datos recibidos
          this.estadisticas.usuariosNuevosEmpresa.series = [stats.TOTAL_USUARIOS_NUEVOS, stats.TOTAL_USUARIOS - stats.TOTAL_USUARIOS_NUEVOS];
          this.estadisticas.nuevosUsuarios = stats.TOTAL_USUARIOS_NUEVOS
          // Renderizar o actualizar gráfico
          if (this.estadisticas.usuariosNuevosEmpresa.chartEl) {
            this.estadisticas.usuariosNuevosEmpresa.chartEl.updateSeries(this.estadisticas.usuariosNuevosEmpresa.series);
          } else {
            let options = {
              series: this.estadisticas.usuariosNuevosEmpresa.series,
              labels: this.estadisticas.usuariosNuevosEmpresa.labels,
              chart: { type: 'donut' },
              legend: { position: 'bottom' }
            };

            this.estadisticas.usuariosNuevosEmpresa.chartEl = new ApexCharts(document.querySelector(`#${this.estadisticas.usuariosNuevosEmpresa.chartID}`), options);
            this.estadisticas.usuariosNuevosEmpresa.chartEl.render();
          }

        } else {
          console.error("Error en la respuesta del servidor:", response.data.message);
        }
      } catch (error) {
        console.error("Error en la solicitud de estadísticas de nuevos usuarios por rango de fecha:", error);
      }
    },
    async getVisitasEmpresaByDateRange() {
      try {
        const { start, end } = this.selectedDates;
        console.log(`Consultando estadísticas por rango de fecha: start=${start.format('YYYY-MM-DD')}, end=${end.format('YYYY-MM-DD')}`);
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/visitas/empresa/rango/?empresa_id=${this.selectedEmpresa}&start_date=${start.format('YYYY-MM-DD')}&end_date=${end.format('YYYY-MM-DD')}`);

        if (response.data) {
          let stats = response.data;
          console.log('Estadísticas por rango de fecha PARA EMPRESA:', stats);

          // Supongo que 'TOTAL_VISITAS' es el campo correcto
          this.estadisticas.visitasEmpresaRango.series = [stats.TOTAL_VISITAS];
          this.generarGrafica(this.estadisticas.visitasEmpresaRango);
        } else {
          console.error("Error en la respuesta del servidor:", response.data.message);
        }
      } catch (error) {
        console.error("Error visitas por rango de fecha:", error);
      }
    },
    async getTopUsuarios() {
      const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuarios/masvisitas/?empresa_id=${this.selectedEmpresa}`);
      let top5Usuarios = response.data.map(item => ({
        NOMBRE: item.NOMBRE,
        visitas: item.visitas
      }));

      this.estadisticas.topUsuarios.series = top5Usuarios.map(item => item.visitas);
      this.estadisticas.topUsuarios.labels = top5Usuarios.map(item => item.NOMBRE);

      this.generarGrafica(this.estadisticas.topUsuarios);

    },
    //Estadisticas vista USUARIOS EMPRESARIALES
    filtrar() {
      if (this.selectedUsuario) {
        this.mostrarGraficas = true; // Mostrar siempre las gráficas de vistas y clics
        if (!this.selectedDates.start && !this.selectedDates.end) {
          this.fechasSeleccionadas = false; // No hay fechas seleccionadas
          this.getEstadisticasVistas();
          this.getEstadisticasMosaicos();
          console.log("Filtrar sin fechas:");
        } else if (this.selectedDates.start && this.selectedDates.end) {
          this.fechasSeleccionadas = true; // Hay fechas seleccionadas
          this.getEstadisticasVistas();
          this.getEstadisticasMosaicos();
          this.getVisitasByDateRange();
          console.log("Filtrar con fechas:");
        }
      }
    },
    async getVisitasByDateRange() {
      try {
        const { start, end } = this.selectedDates;
        console.log(`Consultando estadísticas por rango de fecha: start=${start.format('YYYY-MM-DD')}, end=${end.format('YYYY-MM-DD')}`);
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuario/visitasrango/?usuario_id=${this.selectedUsuario}&start_date=${start.format('YYYY-MM-DD')}&end_date=${end.format('YYYY-MM-DD')}`);

        if (response.data) {
          let stats = response.data;
          console.log('Estadísticas por rango de fecha:', stats);

          // Supongo que 'TOTAL_VISITAS' es el campo correcto
          this.estadisticas.visitasRango.series = [stats.TOTAL_VISITAS];
          this.generarGrafica(this.estadisticas.visitasRango);
        } else {
          console.error("Error en la respuesta del servidor:", response.data.message);
        }
      } catch (error) {
        console.error("Error visitas por rango de fecha:", error);
      }
    },

    async getEstadisticasVistas() {
      try {
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuario/estadistica/?usuario_id=${this.selectedUsuario}`);
        let stats = response.data;
        this.nombreUsuario = stats.data[0].NOMBRE;
        this.estadisticas.views = stats.data[0].VIEWS;
        this.estadisticas.visits = stats.data[0].VISITS;
        this.estadisticas.vistas.series = [stats.data[0].VISITS, stats.data[0].VIEWS];
        this.generarGrafica(this.estadisticas.vistas);

        this.estadisticas.totalVistasUsuario = stats.data[0].VISITS;
      } catch (error) {
        console.error("Error estadisticas:", error);
      }
    },
    async getEstadisticasMosaicos() {
      try {
        const response = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuario/mosaicos/?usuario_id=${this.selectedUsuario}`);
        const respClicsMosaicos = await axios.get(`${GLOBAL_APISERVER}/private/buzzmexico/usuario/clicsmosaicos/?usuario_id=${this.selectedUsuario}`);
        let stats = response.data.data;
        this.totalClics = respClicsMosaicos.data.TOTAL_CLICS;
        let mosaicos = stats.map(item => ({
          TIPO: item.TIPO === 'whats' ? 'whatsapp' : item.TIPO,
          CLICS_MOSAICO: item.CLICS_MOSAICO
        }));

        this.estadisticas.mosaicos.series = mosaicos.map(item => item.CLICS_MOSAICO);
        this.estadisticas.mosaicos.labels = mosaicos.map(item => item.TIPO);

        this.generarGrafica(this.estadisticas.mosaicos);
      } catch (error) {
        console.error("Error estadisticas:", error);
      }
    },
    generarGrafica(informacion) {
      let elemento = informacion;

      let options = {
        labels: elemento.labels,
        series: [{
          data: elemento.series,
        }],
        chart: {
          type: 'bar'
        },
        plotOptions: {
          bar: {
            horizontal: false,
            distributed: true
          }
        },
        xaxis: {
          categories: elemento.labels
        },
        legend: {
          position: 'bottom'
        },
        colors: ['#008FFB', '#00E396'],
      };

      if (!elemento.chartEl) {
        elemento.chartEl = new ApexCharts(document.querySelector(`#${elemento.chartID}`), options);
        elemento.chartEl.render();
      } else {
        elemento.chartEl.updateOptions(options);
      }
    },
    init_daterange() {
      var picker = $('#date_range_picker');
      var start = moment().subtract(29, 'days');  // Inicializar start con 29 días atrás
      var end = moment();  // Inicializar end con la fecha actual

      const cb = (start, end) => {
        this.selectedDates.start = start;
        this.selectedDates.end = end;
        this.fechasSeleccionadas = true; // Se han seleccionado fechas

        var range = start.format('MMM D') + ' a ' + end.format('MMM D');
        this.selectedDates.rango = range;

        $('#date_range_picker_date').html(range);
      };

      // Llamar a cb con las fechas por defecto para establecer el rango inicial
      cb(start, end);

      // Resto del código para inicializar el date picker
      picker.daterangepicker({
        startDate: start,
        endDate: end,
        opens: 'left',
        applyClass: 'btn-primary',
        cancelClass: 'btn-light-primary',
        ranges: {
          'Últimos 30 días': [moment().subtract(29, 'days'), moment()],
          'Este mes': [moment().startOf('month'), moment().endOf('month')],
          'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
      }, cb);
      picker.on('apply.daterangepicker', (ev, picker) => {
        cb(picker.startDate, picker.endDate);
      });

      picker.on('cancel.daterangepicker', () => {
        this.selectedDates.start = null;
        this.selectedDates.end = null;
        this.fechasSeleccionadas = false; // Se han deseleccionado fechas
        $('#date_range_picker_date').html('Seleccionar fechas');
      });
    },
    desactivarBuscador() {
      this.buscadorOff = true;
      $('#usuario-select').val(null).trigger('change');
    },
    activarBuscador() {
      this.buscadorOff = false
    },
    desactivarBuscadorEmpresa() {
      this.buscadorEmpresaOff = true;
      $('#empresa-select').val(null).trigger('change');
    },
    activarBuscadorEmpresa() {
      this.buscadorEmpresaOff = false
    },
    clickGeneral() {
      this.desactivarBuscador();
      this.desactivarBuscadorEmpresa();
    },
    clickEmpresa(){
      this.desactivarBuscador();
      this.activarBuscadorEmpresa();
    },
    clickUsuarios(){
      this.activarBuscador();
      this.activarBuscadorEmpresa();
    }
  }
});
