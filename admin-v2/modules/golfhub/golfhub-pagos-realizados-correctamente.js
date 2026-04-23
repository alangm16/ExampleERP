axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var sharedStore = {
    data: {
      arrayLength: 0,
    },
};

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appSearch.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_zona: [],
        zona_elegido: null,
        fecha_inicial: null,
        fecha_final: null,
        procedencia_elegido: null,
        pago_elegido: null,
        shared: sharedStore
    },
    computed: {
        arrayLength() {
          return this.shared.data.arrayLength; // Accede al valor del almacén
        },
      },
    mounted: function () {
        this.get_lista_zonas();
    },
    methods: {
        get_lista_zonas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/public/golfhub/zona_reservacion/');
            this.lista_zona = response.data.data;

            this.lista_zona = this.lista_zona.map(zona => {
                if (!zona) return '';
                return zona.charAt(0).toUpperCase() + zona.slice(1);
            });

            console.log(this.lista_zona);

        },
        buscar: async function()
        {
            app.filtrar_reservaciones();

        },
    },
});

var app = new Vue({
    el: '#vue-content-prc',
    data: {
        lista_reservaciones_p: [],
        shared: sharedStore,
    },
    watch: {
        lista_reservaciones_p() {
          this.updateArrayLength();
        },
    },    
    mounted: function () {
        
        // Crear la tabla
        this.table = $('#datatable-pagos').DataTable({
            responsive: true,
            columns: [
                { data: 'FECHA' },
                { data: 'ZONA' },
                { data: 'TOTAL' },
                { data: 'NOMBRE' },
                { data: 'PROCEDENCIA' },
                { data: 'TIPO_PAGO' },
            ],
            buttons: [
                'print',
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5',
            ]
        });
        // Carga de datos del filtrado
        this.filtrar_reservaciones();
        // Exportar los datos
        this.table.buttons().container().appendTo('#buttons-container');
        $('#export_print').on('click', function (e) {
            e.preventDefault();
            app.table.button(0).trigger();
        });

        $('#export_copy').on('click', function (e) {
            e.preventDefault();
            appContent.table.button(1).trigger();
        });

        $('#export_excel').on('click', function (e) {
            e.preventDefault();
            app.table.button(2).trigger();
        });

        $('#export_csv').on('click', function (e) {
            e.preventDefault();
            app.table.button(3).trigger();
        });

        $('#export_pdf').on('click', function (e) {
            e.preventDefault();
            app.table.button(4).trigger();
        });
    },

    methods: {
        filtrar_reservaciones: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/public/golfhub/pagos_realizados_correctamente/?zona=${appSearch.zona_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&procedencia=${appSearch.procedencia_elegido}&pago=${appSearch.pago_elegido}`);
            this.lista_reservaciones_p = response.data.data;

            console.log('Datos de reservaciones:', this.lista_reservaciones_p);

            // Limpia y agrega los nuevos datos a la tabla
            this.table.clear();
            this.table.rows.add(this.lista_reservaciones_p).draw();
        },
        actualiza_tabla: function () {
            this.filtrar_reservaciones();
        },
        updateArrayLength() {
            this.shared.data.arrayLength = this.lista_reservaciones_p.length;
        },
    },
});
