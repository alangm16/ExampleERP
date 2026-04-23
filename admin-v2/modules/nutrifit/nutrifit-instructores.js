axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
  el: '#vue-content',
  data: {
    personal: [],
    table: "",
    instructores: [],
    instructor: {},
    estado_modal: "nuevo",
    foto_instructor: null,
    editarUsuario: false,
    button_quitar_foto_instructor: false,
    fotoPorDefecto: "2023042100171487a9924f1fbf6d9e88f7e5dfb4f840e9.png",
  },
  mounted: function () {
    let th = this;
    this.carga_instructores();
      $('[data-toggle="tooltip"]').tooltip();
      $('#datatable-instructores').on( 'draw.dt', function () {
      $('[data-toggle="tooltip"]').tooltip();
    });
    $("#kt_subheader").on("click", ".agregar-instructor", function() {
      th.show_modal_nuevo_instructor(0);
    });
    $("#datatable-instructores").on("click", ".editar-instructor", function() {
      // let self_input = $(this);
      let lote = $(this)[0];
      let id = $(lote).attr("key");
      th.show_modal_nuevo_instructor(id);
    });
    $("#datatable-instructores").on("click", ".eliminar-instructor", function() {
      let self_input = $(this);
      let instructor = $(this)[0];
      let id = $(instructor).attr("key");
      Swal.fire({
        title: "¿Estás seguro de eliminarlo?",
        text: "El instructor ya no estará disponible",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Si, deseo eliminarlo",
        confirmButtonColor: "2B78C0",
        cancelButtonText: "Cancelar",
        cancelButtonColor: "#C82333",
      }).then(function(result) {
        if (result.value) {
          th.eliminar_instructor(id);
        }
      });
    });
    let foto_instructor = new KTImageInput('foto_instructor');
    foto_instructor.on('change', function(imageInput) {
      $("#image-wrapper-foto-instructor").css("background-position", `center`);
    });
  },
  updated: function(){
  },
  methods: {
    actualizar_tabla: function() {
      this.table.destroy();
      this.carga_instructores();    
    },
    carga_instructores: function () {
      let th = this;
      axios
        .get(GLOBAL_APISERVER + '/private/nutrifit/all_instructores/')
        .then(response => { 
          // console.log(response.data.data);
          let instructores = response.data.data;
          th.instructores = instructores;
          this.table = $('#datatable-instructores').DataTable({
            responsive: true,
            pageLength: 50,
            data: instructores,
            searching:true,
            lengthChange:false,
            columns: [
              {data: 'ID'},
              {data: 'NOMBRE'},
              {data: 'EMAIL'},
              {data: 'FOTO', render : function(data) {
                if(data === "" || data == " "){
                  return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                }else{
                  return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                }
              }},
              {data: 'INFORMACION'},
              // {data: 'STATUS', render: function (data) {
                 // if (data === "ACTIVO") {
                //   return `<div style="color: #fff; background: green; padding:3px; border-radius: 3px; text-align:center;">${data}<div/>`;
                // } else {
                //   return `<div style="color: #fff; background: orange; padding:3px; border-radius: 3px; text-align:center;">${data}<div/>`;
                // }
              // }},
              {data: 'FECHA_CREACION'},
              {data: 'ID'}
            ],
            buttons: [
              'print',
              'copyHtml5',
              'excelHtml5',
              'csvHtml5',
              'pdfHtml5',
            ],
            order: [[ 6, "DESC" ]],
            language: {
              processing:     "Procesando...",
              search:         "Buscar",
              lengthMenu:     "Mostar _MENU_ registros",
              info:           "Mostrando _START_ a _END_ de _TOTAL_ registros",
              infoEmpty:      "No se encontraron ventas",
              infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
              infoPostFix:    "",
              loadingRecords: "Cargando Registros",
              zeroRecords:    "No se encontraron registros",
              emptyTable:     "No hay datos disponibles",
              aria: {
                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                sortDescending: ": activer pour trier la colonne par ordre décroissant"
              }
            },
            columnDefs: [
              {
                targets: 6,
                orderable: false,
                render: function (data, type, full, meta) {
                  // <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-tecnico" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar tecnico">
                  //                           <i class="fas fa-trash"></i>
                  //                       </a>
                  return `
                    <a class="btn btn-sm btn-warning btn-text-warning btn-hover-warning btn-icon mr-2 editar-instructor" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar instructor">
                      <i class="fas fa-edit text-white"></i>
                    </a>
                    <a class="btn btn-sm btn-danger btn-text-danger btn-hover-danger btn-icon mr-2 eliminar-instructor" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar instructor">
                      <i class="fas fa-trash text-white"></i>
                    </a>
                    <a href="./?view=nutrifit-gestionar-horarios&menu=nutrifit-gestionar-horarios&id=${data}" class="btn btn-sm btn-primary btn-text-primary btn-hover-primary btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Gestionar horario">
                      <i class="fas fa-clock text-white"></i>
                    </a>
                  `;
                },
              }
            ],
          });
          $('#searchOuter').keyup(function(){
            th.table.search($(this).val()).draw();
          });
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
        });
    },
    show_modal_nuevo_instructor: function(id_instructor) {
      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });
      if (id_instructor != 0) {
        $("#modal-nuevo-instructor-label").html("Editar instructor");
        $("#modal-nuevo-instructor").modal("show");
        this.estado_modal = "existente";
        this.obtener_instructor(id_instructor);
      } else {
        $("#modal-nuevo-instructor-label").html("Agregar instructor");
        $("#modal-nuevo-instructor").modal("show");
        this.estado_modal = "nuevo";
        $("#txtNombre").val("");
        $("#txtEmail").val("");
        $("#txtInfo").val("");
        $("#image-wrapper-logo-empresa").css("background-image", `url('assets/media/clever/no-image.png')`).css("background-position", `center`);
        this.instructor = {};
      }
      KTApp.unblockPage();
    },
    obtener_instructor: function(id_instructor) {
      axios
        .get( GLOBAL_APISERVER + "/private/nutrifit/instructor/?id="+id_instructor)
        .then(response => {
          if (response.data.response === "error") return;
          // console.log(response.data.data[0]);
          let { ID, NOMBRE, EMAIL, FOTO, INFORMACION, COSTO_CITA } = response.data.data[0];
          $("#txtNombre").val(NOMBRE);
          $("#txtEmail").val(EMAIL);
          $("#txtFoto").val(FOTO);
          $("#txtInfo").val(INFORMACION);
          $("#txtCostoCita").val(COSTO_CITA);
          this.instructor.ID = ID;
          this.instructor.NOMBRE = NOMBRE;
          this.instructor.EMAIL = EMAIL;
          this.instructor.INFORMACION = INFORMACION;
          this.instructor.COSTO_CITA = COSTO_CITA;
          this.foto_instructor = FOTO;
          if(this.foto_instructor) {
            $("#image-wrapper-foto-instructor").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.foto_instructor}')`)
              .css("background-position", `center`);
          }
        })
        .catch(error => {
          console.log(error);
        });
    },
    guardar_instructor: async function() {
      if(!this.instructor.NOMBRE) return toastr.error("Escribe un nombre");
      if(!this.instructor.EMAIL) return toastr.error("Escribe una email");
      if (!this.instructor.INFORMACION) return toastr.error("Escribe la información");
      if (!this.instructor.COSTO_CITA) return toastr.error("Escribe el costo de las citas");
      if (this.button_quitar_foto_instructor && document.querySelector('[name="foto_instructor"]').files.length === 0) {
        this.foto_instructor = null;
      } else {
        await this.subir_foto_instructor();
      }

      if (this.estado_modal === "existente") {
        this.editarUsuario = true;
        let post_data = {
          ID: this.instructor.ID,
          NOMBRE: this.instructor.NOMBRE,
          EMAIL: this.instructor.EMAIL,
          FOTO: this.foto_instructor || this.fotoPorDefecto,
          INFORMACION: this.instructor.INFORMACION,
          COSTO_CITA: this.instructor.COSTO_CITA,
        }
        // console.log(post_data);
        axios
          .put(GLOBAL_APISERVER + "/private/nutrifit/update_instructor/", post_data)
          .then(response => {
            if(response.data.response === "error"){
              return toastr.error(response.data.message);  
            } else if(response.data.response === "warning") {
              return toastr.warning(response.data.message);  
            }       
            Swal.fire("Excelente!","Instructor editado", "success");
            location.reload();
          })
          .catch(error => {
            console.log(error);
          })
      } else if (this.estado_modal === "nuevo") {
        this.editarUsuario = false;
        let post_data = {
          NOMBRE: this.instructor.NOMBRE,
          EMAIL: this.instructor.EMAIL,
          FOTO: this.foto_instructor || this.fotoPorDefecto,
          INFORMACION: this.instructor.INFORMACION,
          COSTO_CITA: this.instructor.COSTO_CITA
        }
        // console.log(post_data);
        axios
          .post(GLOBAL_APISERVER + "/private/nutrifit/instructor/", post_data)
          .then(response => {
            // console.log(response);
            if(response.data.response === "error"){
              return toastr.error(response.data.message);  
            } else if(response.data.response === "warning") {
              return toastr.warning(response.data.message);  
            }  
            Swal.fire("Excelente!","Instructor agregado", "success");
            location.reload();
          })
          .catch(error => {
            console.log(error);
          })
      }
    },
    subir_foto_instructor: async function() {
      const th = this;
      const formData = new FormData();
      if (document.querySelector('[name="foto_instructor"]').files.length === 0) {
        //console.log("no files");
        return;
      }
      const foto_instructor = document.querySelector('[name="foto_instructor"]').files;
      //Compresión imagen
      var fotoInstructor = await new Promise((resolve, reject) => {
        new Compressor(foto_instructor[0], {
          success: resolve,
          error: reject
        });
      });
      //Convertir de tipo Blob a File
      let fotoInstructorFile = new File([fotoInstructor], fotoInstructor.name, { type: fotoInstructor.type });
      if (foto_instructor.length > 0) {
        formData.append('myFile', fotoInstructorFile);
      }
      return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      }).then(function(response) {
        if (response.data.response === "ok") {
          th.foto_instructor = response.data.filename;
        }
      })
      .catch(function(error) {
        console.log(error);
      });
    },
    eliminar_instructor: function(id) {
      let th = this;
      let put_data = {
        ID: id,
        EMAIL: this.instructor.EMAIL     
      }
      // console.log(id);
      axios.put(GLOBAL_APISERVER + "/private/nutrifit/instructor/activo/?id="+id)
        .then(function(response) {
          if(response.data.response === "success"){
            th.errors_inputs = [];
            Swal.fire({
              title: "¡Excelente!",
              text: "Instructor eliminado",
              icon: "success",
              comfirmButtonText: "Ok"
            }).then(result => {
              if (result.isConfirmed) {
                location.reload();
              }
            })
          } else if (response.data.response === 'warning') {
            let {message, errors} = response.data;
            th.errors_inputs = errors;
            toastr.warning(`${message}`);
          } else {
            toastr.error(response.data.message);
          }})
        },
  },
});