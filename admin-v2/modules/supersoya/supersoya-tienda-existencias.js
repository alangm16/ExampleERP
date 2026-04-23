axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
var app = new Vue({
  el: '#vue-content',
  data: {
    tclave,
    tnombre: '',
    tienda: {},
  },
  mounted:function(){
    let th = this;
    if(tclave) {
      this.tienda.TCLAVE = tclave;               	
    } 
    this.productos_existencias();
    this.getNombreTienda();
    $('#export_print').on('click', function(e) {
      e.preventDefault();
      th.table.button(0).trigger();
    });
    $('#export_copy').on('click', function(e) {
      e.preventDefault();
      th.table.button(1).trigger();
    });
    $('#export_excel').on('click', function(e) {
      e.preventDefault();
      th.table.button(2).trigger();
    });
    $('#export_csv').on('click', function(e) {
      e.preventDefault();
      this.table.button(3).trigger();
    });
    $('#export_pdf').on('click', function(e) {
      e.preventDefault();
      th.table.button(4).trigger();
    });
    this.cambiarNombreTitulo();
  },
  methods: {
    getNombreTienda: async function () {
      let th = this;
      await axios.get(GLOBAL_APISERVER + "/private/supersoya/tienda_nombre/with_id/?id="+th.tienda.TCLAVE)
      .then(response => {
        this.tnombre = response.data[0].TNOMBRE;
      }).catch(error => {
        console.log(error);
      });
    },
    productos_existencias:function() {
      let th = this;
      axios.get(GLOBAL_APISERVER + '/private/supersoya/existencia_productos_by_tienda/?id_tienda='+th.tienda.TCLAVE)
      .then(response => {
        let reporte = response.data;
        this.table = $('#datatable-existencias').DataTable({
          responsive: true,
          data: reporte.data,
          columns: [
            {data: 'NOMBRE_PRODUCTO',
            render: function(data, type, full, meta) {     
              if(full.TCLAVE){
                return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                  ${data}
                </a></div>`; 
              }else{
                return `<div class="">${data}</div>`;
              }                               
            },},
            {data: 'MINIMAS'},
            {data: 'MAXIMAS'},
            {
              data: 'EXISTENCIAS',
              render: function(data) {
                return parseInt(data); 
              }
            },
            {data: function(data,type,full,meta){return `$${data.COSTO}`}, className: "dt-center"},
            {data: function(data,type,full,meta){return `$${data.VENTA}`}, className: "dt-center"},
            {data: function(data,type,full,meta){return data.BLOQUEADO == 1 ? 'Bloqueado' : data.IACTIVO == 1 ? 'Activo' : 'Inactivo'}, className: "dt-center"},
            // {
            //   data: function (data, type, full, meta) {
            //     if (parseInt(data.EXISTENCIAS) > 0) {
            //       return true;
            //     } else {
            //       return false;
            //     }
            //   },
            //   visible: false
            // }
          ],
          buttons: [
            'print',
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5',
          ],
          "lengthChange": false,
          order: [[ 0, "asc" ]],
          pageLength: 100,
          language: {
            processing:     "Procesando...",
            search:         "Buscar",
            lengthMenu:     "Mostar _MENU_ registros",
            info:           "Mostrando registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
            infoEmpty:      "No se encontraron registros",
            infoFiltered:   "(Se encontraron _TOTAL_ resultados con ese filtro)",
            infoPostFix:    "",
            loadingRecords: "Cargando Registros",
            zeroRecords:    "No se encontraron registros",
            emptyTable:     "No hay datos disponibles",
            aria: {
              sortAscending:  ": activer pour trier la colonne par ordre croissant",
              sortDescending: ": activer pour trier la colonne par ordre décroissant"
            }
          },
          dom: 'lrtip'
        });
        $('#searchOuter').keyup(function(){
          th.table.search($(this).val()).draw();
        });
        $('#filtrarTiendaProductos').on('click', function() {
          let existCheckbox = $('#exists-checkbox').is(':checked');
          let nonExistCheckbox = $('#non-exists-checkbox').is(':checked');
          if (existCheckbox && !nonExistCheckbox) {
            th.table.column(6).search('true').draw();
          } else if (!existCheckbox && nonExistCheckbox) {
            th.table.column(6).search('false').draw();
          }            
        });
      })
      .catch(function (error) {
        console.log(error);
      }) 
    },
    descargaExcelTiendaExistencias: async function(){
      let table = document.getElementById("both_tables_excel_tienda_existencias");
      TableToExcel.convert(table, {
        name: 'Existencias productos '+this.tnombre+'.xlsx',
        sheet: {
          name: this.tnombre
        }
      });
      // console.log("dias",this.dias);
    },
    cambiarNombreTitulo: function(){
      let modulo = document.getElementById('moduloName').textContent;
      let vista = document.getElementById('vistaNombre').textContent;
      document.title = modulo.trim() +' - '+vista.trim();
    }
  }
});
