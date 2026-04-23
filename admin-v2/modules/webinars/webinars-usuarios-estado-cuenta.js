axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var detallesUsuario = new Vue({
  el: '#detallesUsuario',
  data: {
    id_usuario: '',
    mensaje: 'Hellouw Alan',
    nombre: '',
    email: '',
    fechaInicial: null,
    fechaFinal: null,
  },
  mounted: function(){
    console.log(this.mensaje);
    this.getEstadosCuenta();
    this.estadosDeCuenta();
    
  },
  methods: {
    filtrarPorFecha: function(){
      let table = $('#datatable-cursos').DataTable();
      // console.log(this.fechaInicial, this.fechaFinal);
      let fechaInicial = this.fechaInicial;
      let fechaFinal = this.fechaFinal;
      table
        .column(1)
        .search(`^${fechaInicial}$|${fechaInicial}.*${fechaFinal}|${fechaFinal}$`, true, false)
        .draw();
    },
    borrarFiltros: function(){
      let table = $('#datatable-cursos').DataTable();
      table
      .search('')
      .columns().search('')
      .draw();
    },
    getEstadosCuenta: async function(){
      const response = await axios.get(GLOBAL_APISERVER + `/private/webinars/usuario/?id=${id}`)
      try {
        if(response){
          this.id_usuario = response.data.data[0].ID_USUARIO_PUBLICO;
          this.email = response.data.data[0].EMAIL;
          this.nombre = response.data.data[0].NOMBRE;
        } 
      } catch (error) {
        console.log(error);
      }
    },
    estadosDeCuenta: async function() {
        KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });
    await axios
    .get(GLOBAL_APISERVER + `/private/webinars/estados-cuentas/?id=${id}`)
    .then(response => {
      
      let estadosCuenta = response.data.data
      // console.log(estadosCuenta);
      this.table = $('#datatable-cursos').DataTable({
        responsive: true,
        data: estadosCuenta,

        buttons: [
          'print',
          'copyHtml5',
          'excelHtml5',
          'csvHtml5',
          'pdfHtml5',
      ],

      columns: [
        {data: 'ID_SALDO', render : function(data,){
          return `<p class="text-center">${data}</p>`
        }},
        {data: 'FECHA_PAGO', render : function(data,){
          return `<p class="text-center">${data}</p>`
        }},
        {data: 'NOMBRE', render : function(data,){
          return `<p class="text-center">${data}</p>`
        }},
        {data: 'LUGAR_COBRO', render : function(data){
          return `<p class="text-center">${data}</p>`
        }},
        {data: 'MONTO', render : function(data){
          return `<p class="text-center">$${data}</p>`
        }},
        {data: 'MONTO', render : function(data){
          return `<p class="text-center text-danger">$-${data}</p>`
        }},
        {data: 'SALDO_TOTAL', render : function(data){
          return `<p class="text-center">$${data}</p>`
        }},
        /* {data: 'ID_SALDO', render : function(){
          return `
                <div class="dropdown dropdown-inline"><i class="fas fa-edit"></i></div>
                <div class="dropdown dropdown-inline"><i class="fas fa-trash"></i></div>`
               ;
        }}, */
        
      ],
      order: [],
      language: {
        processing:     "Procesando...",
        search:         "Buscar",
        lengthMenu:     "Mostrar _MENU_ estados de cuenta",
        info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ estados de cuenta encontrados  ",
        infoEmpty:      "No se encontraron cursos",
        infoFiltered:   "(Se encontraron _TOTAL_ estados de cuenta)",
        infoPostFix:    "",
        loadingRecords: "Cargando registros",
        zeroRecords:    "No se encontraron registros",
        emptyTable:     "No se encontraron registros",
        aria: {
          sortAscending:  ":orden ascendente",
          sortDescending: ":orden descendente"
        } 
        },
      });
      KTApp.unblockPage();
    })
    .catch(function (error) {
      console.log(error);
      KTApp.unblockPage();
    })
  }
  }
})