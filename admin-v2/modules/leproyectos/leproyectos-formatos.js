axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests
var app = new Vue({
  el: "#vue-content",
  data: {
    id_proyecto: "",
    nombre_proyecto: "",
    id_cuestionario: "",
    nombre_cuestionario: "",
    documento: "",
    cuestionarios: [],
    selectedOptionOrder: null,
    select_cuestionario: {},
    nuevo_cuestionario: {
      NOMBRE_CUESTIONARIO: "",
      TIPO: "",
      ORDEN: "",
      ACTIVO: "",
    },
  },
  computed: {
    options() {
      // Generar las opciones según la longitud de la variable cuestionarios
      return Array.from({ length: this.cuestionarios.length + 1 }, (value, index) => index);
    },
  },
  mounted: function () {
    this.cargarFormatos();

    $("#datatable-formatos").on("click", ".ver-formato", (e) => {
      const key = $("#datatable-formatos")
        .DataTable()
        .row($(e.target).closest("tr"))
        .data();
      this.buscarInfo(key.ID);
    });

    $("#datatable-formatos").on("click", ".eliminar-formato", (e) => {
      const key = $("#datatable-formatos")
        .DataTable()
        .row($(e.target).closest("tr"))
        .data();
      this.eliminarFormato(key.ID);
    });
  },
  methods: {
    
    buscarInfo: function (id) {
      this.select_cuestionario = this.cuestionarios.find(
        (cuestionario) => cuestionario.ID == id
      );
      $("#input-nombre").val(this.select_cuestionario.NOMBRE_CUESTIONARIO);
      $("#input-tipo").val(this.select_cuestionario.TIPO);
      $("#input-orden").val(this.select_cuestionario.ORDEN);
      $("#input-activo").val(this.select_cuestionario.ACTIVO);
    },
    crearFormato: function () {

      KTApp.blockPage({
        overlayColor: "#000000",
        state: "primary",
        message: "Procesando...",
      });

      const data = {
        NOMBRE_CUESTIONARIO: $("#input-nuevo-nombre").val(),
        TIPO: $("#input-nuevo-tipo").val(),
        ORDEN: $("#input-nuevo-orden").val(),
        ACTIVO: $("#input-nuevo-activo").val(),
      };
      console.log(data);
      
      axios
        .post(
          GLOBAL_APISERVER + "/private/leconsultoria/create/cuestionario-kardex/",
          data
        )
        .then((response) => {
          console.log(response);
          KTApp.unblockPage();
          Swal.fire({
            title: "¡Listo!",
            text: "Se ha creado el formato",
            icon: "success",
            confirmButtonText: "Ok",
          }).then((result) => {
            if (result.isConfirmed) {
              location.reload();
            }
          });
        })
        .catch((error) => {
          console.log(error);
          KTApp.unblockPage();
          Swal.fire({
            title: "¡Error!",
            text: "No se pudo crear el formato",
            icon: "error",
            confirmButtonText: "Ok",
          });
        });
    },
    eliminarFormato: function (id) {
      Swal.fire({
        title: "¿Estás seguro?",
        text: "No podrás revertir esta acción",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Si, eliminar",
        cancelButtonText: "No, cancelar",
      }).then((result) => {
        if (result.isConfirmed) {
          axios.delete( GLOBAL_APISERVER + "/private/leconsultoria/destroy/cuestionario-kardex", { id: id})
            .then((response) => {
              console.log(response);
              Swal.fire({
                title: "¡Listo!",
                text: "Se ha eliminado el formato",
                icon: "success",
                confirmButtonText: "Ok",
              }).then((result) => {
                if (result.isConfirmed) {
                  location.reload();
                }
              });
            })
            .catch((error) => {
              console.log(error);
              Swal.fire({
                title: "¡Error!",
                text: "No se ha podido eliminar el formato",
                icon: "error",
                confirmButtonText: "Ok",
              });
            });
        }
      });
    },
    actualizarFormato: function () {
      KTApp.blockPage({
        overlayColor: "#000000",
        state: "primary",
        message: "Procesando...",
      });

      const data = {
        ID: this.select_cuestionario.ID,
        NOMBRE_CUESTIONARIO: $("#input-nombre").val(),
        TIPO: $("#input-tipo").val(),
        ORDEN: $("#input-orden").val(),
        ACTIVO: $("#input-activo").val(),
      };

      axios
        .put(
          GLOBAL_APISERVER + "/private/leconsultoria/update/cuestionario-kardex/",
          data
        )
        .then((response) => {
          //console.log(response);
          KTApp.unblockPage();
          Swal.fire({
            title: "¡Listo!",
            text: "Se ha actualizado el formato",
            icon: "success",
            confirmButtonText: "Ok",
          }).then((result) => {
            if (result.isConfirmed) {
              location.reload();
            }
          });
        })
        .catch((error) => {
          console.log(error);
          KTApp.unblockPage();
          Swal.fire({
            title: "¡Error!",
            text: "No se ha podido actualizar el formato",
            icon: "error",
            confirmButtonText: "Ok",
          });
        });
    },
    cargarFormatos: function () {
      KTApp.blockPage({
        overlayColor: "#000000",
        state: "primary",
        message: "Procesando...",
      });

      axios
        .get(GLOBAL_APISERVER + "/private/leconsultoria/formatos/")
        .then((response) => {
          console.log("RESPONSE: ",response);
          let cuestionarios = response.data ?? [];

          this.cuestionarios = cuestionarios;

          this.table = $("#datatable-formatos").DataTable({
            responsive: true,
            data: cuestionarios,
            columns: [
              {
                data: "NOMBRE_CUESTIONARIO",
              },
              {
                data: "ID",
              },
            ],
            buttons: [
              "print",
              "copyHtml5",
              "excelHtml5",
              "csvHtml5",
              "pdfHtml5",
            ],
            order: [],
            language: {
              processing: "Procesando...",
              search: "Buscar",
              lengthMenu: "Mostar _MENU_ registros",
              info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
              infoEmpty:
                "No se encontraron cuestionarios asociados con el proyecto",
              infoFiltered:
                "(Se encontraron _TOTAL_ registros en este periodo)",
              infoPostFix: "",
              loadingRecords: "Cargando Registros",
              zeroRecords: "No se encontraron registros",
              emptyTable: "No hay datos disponibles",
              aria: {
                sortAscending:
                  ": activer pour trier la colonne par ordre croissant",
                sortDescending:
                  ": activer pour trier la colonne par ordre décroissant",
              },
            },
            columnDefs: [
              {
                targets: -1,
                render: function (data, type, row) {
                  return `
                  <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-cuestionario" href="?view=leproyectos-formatos-secciones&menu=leproyectos-formatos&id_cuestionario=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar Cuestionario">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 ver-formato" key="${data}" data-toggle="modal" data-target="#myModal" data-original-title="Editar Formato">
                      <i class="fas fa-clipboard"></i>
                  </a>
                  <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 eliminar-formato" key="${data}" v-click="eliminarFormato(1)" data-original-title="Eliminar Formato">
                      <i class="fas fa-trash"></i>
                  </a>
                  `;
                },
              },
            ],
            pageLength: 50,
          });
          $('[data-toggle="tooltip"]').tooltip();
          $("#datatable-cuestionarios").on("draw.dt", function () {
            $('[data-toggle="tooltip"]').tooltip();
          });
          KTApp.unblockPage();
        })
        .catch(function (error) {
          console.log(error);
          KTApp.unblockPage();
        });
    },
    // ver_modal_imprimir: function (forms, documento) {
    //   this.documento = documento;
    //   $("#modal-imprimir").modal("show");
    // },
  },
});
