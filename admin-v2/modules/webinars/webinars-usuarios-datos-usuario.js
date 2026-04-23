axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var detallesUsuario = new Vue({
  el: '#detallesUsuario',
  data: {
    usuario_id: '',
    creditos: 0,
    porcentaje_barra: 0,
    nombre_curso: '',
    fecha_inicio: '',
    usuario_id_publico: '',
    curso_id: '',
    nombre: '',
    email: '',
    telefono: '',
    birthdate: '',
    edit_nombre: '',
    edit_apellido: '',
    edit_email: '',
    edit_telefono: '',
    edit_birthdate: '',
    table: {},
    saldos: [],
    creditos_extra: 0,
  },
  watch: {
    setUserData: {
      handler: 'getDetallesUsuario',
      immediate: true
    }
  },
  mounted: function () {
    let th = this;
    this.getCursosSaldos();
    this.getCursosInscrito();
    this.getTareasEntregadas();
    $("#datatable-cursos").on("click", ".disable-curso", function() {
      let idDetalle = $(this).data("key");
      let archivado = $(this).data("archivado");
      let action = archivado === 0 ? "disable" : "enable"; // Determinar si se está deshabilitando o habilitando el curso
  
      th.prueba(idDetalle, action, archivado);
    });


  },
  methods: {
    prueba: async function(idDetalle, action, archivado) {
      let actionText = action === "disable" ? "deshabilitar" : "habilitar";
      let confirmButtonText = action === "disable" ? "Deshabilitar" : "Habilitar";
      let icon = action === "disable" ? "warning" : "info";
  
      Swal.fire({
        title: `¿Estás seguro de ${actionText} este curso?`,
        icon: icon,
        showCancelButton: true,
        cancelButtonText: "Cancelar",
        confirmButtonText: confirmButtonText,
      }).then((result) => {
        if (result.isConfirmed) {
          this.disableCurso(idDetalle, archivado);
        }
      })
    },
    getDetallesUsuario: async function () {
      let th = this;
      axios
        .get(GLOBAL_APISERVER + `/private/webinars/usuario/?id=${id}`)
        .then(response => {
          let usuario = response.data.data;
          th.usuario = usuario[0];
          //console.log(th.usuario);
          this.usuario_id = th.usuario.ID;
          //console.log(this.usuario_id);
          th.usuario_id_publico = th.usuario.ID_USUARIO_PUBLICO;  
          if (th.usuario.APELLIDO == null || th.usuario.APELLIDO.length == 0) {
            th.nombre = th.usuario.NOMBRE;
          } else {
            th.nombre = th.usuario.NOMBRE + ' ' + th.usuario.APELLIDO;
          }
          th.email = th.usuario.EMAIL;
          th.telefono = th.usuario.TELEFONO;
          if (th.usuario.FECHA_NACIMIENTO == null) {
            th.birthdate = 'NA';
          } else {
            th.birthdate = th.usuario.FECHA_NACIMIENTO
          }
          th.edit_nombre = th.usuario.NOMBRE;
          th.edit_apellido = th.usuario.APELLIDO;
          th.edit_email = th.usuario.EMAIL;
          th.edit_telefono = th.usuario.TELEFONO;
          th.edit_birthdate = th.usuario.FECHA_NACIMIENTO;
          this.getCreditosUsuario(this.usuario_id).then(creditos => {
            th.creditos = creditos;
            th.porcentaje_barra = th.creditos / 30 * 100; 
            th.porcentaje_barra = th.porcentaje_barra.toFixed(2) + '%';
          });
          this.getCreditosExtra(this.usuario_id);
        })
        .catch(function (error) {
          console.log(error);
        })
    },
    btn_editar_usuario(){
      $("#modal-editar-usuario").modal("show");
      this.getDetallesUsuario();
    },
    editarUsuario: async function(){
      let th = this;
      let put_user = {
        ID_USUARIO_PUBLICO: th.usuario_id_publico,
        ID_USUARIO: th.usuario_id,
        NOMBRE: th.edit_nombre,
        APELLIDO: th.edit_apellido,
        EMAIL: th.edit_email,
        TELEFONO: th.edit_telefono,
        FECHA_NACIMIENTO: th.edit_birthdate,
        CREDITOS_EXTRA: th.creditos_extra 
      }
      console.log(put_user);
      await axios.put(GLOBAL_APISERVER + "/private/webinars/editar-usuario/", put_user)
        .then(function(response) {
          if(response.data.response === "success"){
            Swal.fire({
              title: "¡Excelente!",
              text: "Datos actualizados",
              icon: "success",
              confirmButtonText: "Ok"
            }).then(result => {
              if(result.isConfirmed){
                location.reload();
              }
              else {
                location.reload();
              }
            })
          }
          else {
            toastr.error(response.data.message);
          }
        })
        .catch(function(error) {
          console.log(error);
        });
    },
    getCursosSaldos: async function () {
      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });
      await axios
        .get(GLOBAL_APISERVER + `/private/webinars/saldos/user/?id=${id}`)
        .then(response => {
          let saldos = response.data.data
          console.log("saldos", saldos);
          this.table = $('#datatable-pagos').DataTable({
            responsive: true,
            data: saldos,

            buttons: [
              'print',
              'copyHtml5',
              'excelHtml5',
              'csvHtml5',
              'pdfHtml5',
            ],

            columns: [
              { data: 'ID' },
              { data: 'SALDO_TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
              {
                data: 'SALDO_TOTAL',
                render: function (data, type, full, meta) {
                  let tag_color = "label-light-primary";
                  let tag_text = "Saldado";
                  if (data != 0) {
                    if (data > 0) {
                      tag_color = "label-light-success";
                      tag_text = "Adelanto";
                    }
                    else {
                      tag_color = "label-light-danger";
                      tag_text = "Deuda";
                    }
                  }
                  return `<p class="text-center"><span class="label label-lg ${tag_color} label-inline">${tag_text}</span></p>`;
                }
              },
              {
                data: 'NOMBRE',
                render: function (value) {
                  if (value.length > 30) return value.substr(0, 30) + '...';
                  return `<p  class="text-center">${value}</p>`
                }
              },
              {
                data: 'FECHA_ACTUALIZACION',
                render: function (data) {
                  return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                }
              },
            ],
            order: [],
            language: {
              processing: "Procesando...",
              search: "Buscar",
              lengthMenu: "Mostrar _MENU_ saldos",
              info: "Página _PAGE_ de _PAGES_, de _TOTAL_ saldos en total  ",
              infoEmpty: "No se encontraron saldos",
              infoFiltered: "(Se encontraron _TOTAL_ saldos)",
              infoPostFix: "",
              loadingRecords: "Cargando registros",
              zeroRecords: "No se encontraron registros",
              emptyTable: "No se encontraron registros",
              aria: {
                sortAscending: ":orden ascendente",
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
    },
    getCursosInscrito: async function () {

      var th;

      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });

      await axios
        .get(GLOBAL_APISERVER + `/private/webinars/cursos/usuario2/?id=${id}`)
        .then(response => {
          let cursos = response.data.data
          console.log("cursos", cursos);
          th = this;

          th.table = $('#datatable-cursos').DataTable({
            responsive: true,
            data: cursos,

            buttons: [
              'print',
              'copyHtml5',
              'excelHtml5',
              'csvHtml5',
              'pdfHtml5',
            ],

            columns: [
              { data: 'ID' },
              { data: 'NOMBRE' },
              { data: 'DESCRIPCION' },
              {
                data: 'FECHA_INICIO',
                render: function (data) {
                  return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                }
              },
              {
                data: 'FECHA_FINAL',
                render: function (data) {
                  return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                }
              },
              {
                data: 'ARCHIVADO',
                render: function (data) {
                  if (data == 0) {
                    tag_color = "label-light-success";
                    tag_text = "Activado";
                  }
                  else if (data == 1) {
                    tag_color = "label-light-danger";
                    tag_text = "Desactivado";
                  }
                  return `<p class="text-center"><span class="label label-lg ${tag_color} label-inline">${tag_text}</span></p>`;
                }
              },
              {
                data: 'NOMBRE',
                render: function(data, type, full, meta) { 
                  let disableIcon = full.ARCHIVADO == 0 ? 'fas fa-times-circle' : 'fas fa-check-circle'; // Icono de deshabilitar curso dependiendo del estado de archivado
                  let disableTitle = full.ARCHIVADO == 0 ? 'Deshabilitar curso' : 'Habilitar curso'; // Título del botón dependiendo del estado de archivado

                  return `
                  <a class="btn btn-light btn-hover-primary send-email-link d-inline-block text-center" data-key="${data}" style="width: 40px; height: 40px; line-height: 20px;" title="Correo bienvenida">
                    <i class="flaticon2-mail text-primary" style="vertical-align: middle; font-size: 20px;"></i>
                  </a>
                  
                  <a class="btn btn-light btn-hover-primary disable-curso d-inline-block text-center" data-key="${full.ID_DETALLE}" data-archivado="${full.ARCHIVADO}" style="width: 40px; height: 40px; line-height: 20px;" title="${disableTitle}">
                    <i class="${disableIcon} text-primary" style="vertical-align: middle; font-size: 20px;"></i>
                  </a>
                `;
                }
              }

            ],
            order: [],
            language: {
              processing: "Procesando...",
              search: "Buscar",
              lengthMenu: "Mostrar _MENU_ cursos",
              info: "Página _PAGE_ de _PAGES_, de _TOTAL_ cursos en total  ",
              infoEmpty: "No se encontraron cursos",
              infoFiltered: "(Se encontraron _TOTAL_ cursos)",
              infoPostFix: "",
              loadingRecords: "Cargando registros",
              zeroRecords: "No se encontraron registros",
              emptyTable: "No se encontraron registros",
              aria: {
                sortAscending: ":orden ascendente",
                sortDescending: ":orden descendente"
              }
            },
          });
          KTApp.unblockPage();
        })
        .catch(function (error) {
          console.log(error);
          KTApp.unblockPage();
        });

      $(document).on('click', '.send-email-link', function (event) {
        event.preventDefault();
        var row = $(this).closest('tr');
        var data = th.table.row(row).data();
        var nombre_curso = data.NOMBRE;
        detallesUsuario.sendEmailBienvenida(nombre_curso);
      });

      // $(document).on('click', '.disable-curso', function (event) {
      //   event.preventDefault();
      //   var row = $(this).closest('tr');
      //   var data = th.table.row(row).data();
      //   console.log("data pero de desahabilitar curso", data);
      //   var id_curso = data.ID_DETALLE;
      //   Swal.fire({
      //     title: "¿Estas seguro de deshabilitar este curso?",
      //     icon: "warning",
      //     showCancelButton: true,
      //     cancelButtonText: "Cancelar",
      //     confirmButtonText: "Deshabilitar",
      //   }).then((result) => {
      //     if (result.isConfirmed) {
      //       detallesUsuario.disableCurso(id_curso);
      //     }
      //   })
      // });

    },
    getTareasEntregadas: async function (){
      var th;

      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });

      await axios
      .get(GLOBAL_APISERVER + `/private/webinars/cursos/clases/entregas_by_alumno/?id_alumno=${id}`)
      .then(response => {
        let entregas = response.data.data
        console.log("entregas", entregas);
        th = this;

        th.table = $('#datatable-tareas').DataTable({
          responsive: true,
          data: entregas,

          buttons: [
            'print',
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5',
          ],

          columns: [
            { data: 'TITULO'},
            { data: 'DESCRIPCION'},
            { data: 'CLASE' },
            {data: 'FECHA_CREACION'},
            {data: 'CALIFICACION'}

          ],
          order: [],
          language: {
            processing: "Procesando...",
            search: "Buscar",
            lengthMenu: "Mostrar _MENU_ cursos",
            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ tareas en total  ",
            infoEmpty: "No se encontraron tareas entregadas por el alumno",
            infoFiltered: "(Se encontraron _TOTAL_ cursos)",
            infoPostFix: "",
            loadingRecords: "Cargando registros",
            zeroRecords: "No se encontraron registros",
            emptyTable: "No se encontraron registros",
            aria: {
              sortAscending: ":orden ascendente",
              sortDescending: ":orden descendente"
            }
          },
        });
        KTApp.unblockPage();
      })
      .catch(function (error) {
        console.log(error);
        KTApp.unblockPage();
      });

    },
    async getCreditosUsuario(usuario_id) {
      let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/creditos-usuario/?id_usuario=' + usuario_id);
      let creditos = response.data.data;
      return creditos;
    },
    async getCreditosExtra(usuario_id) {
      let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/creditos-extra/?id_usuario=' + usuario_id);
      this.creditos_extra = response.data.data;
      console.log(this.creditos_extra);
    },
    async recuperarContrasena() {
      await axios.get(GLOBAL_APISERVER + '/private/usuarios/recuperapass/usuario/publicos/?email=' + this.email)
        .then(response => {
          console.log("contraseña recuperada", response);
          if (response.data != null) {
            Swal.fire({
              title: "¡Excelente!",
              text: "Se te ha enviado un correo para recuperar tu contraseña",
              icon: "success",
              comfirmButtonText: "Ok"
            });

          } else {
            console.log("No hay datos");
          }
        }).catch(response => {
          console.log("Error al generar petición: " + response);
          Swal.fire({
            title: "Error",
            text: "Error al generar petición: " + response,
            icon: "error",
            comfirmButtonText: "Ok"
          });
        });
    },
    showTab(tabId) {
      // Oculta todos los divs con clase "card-body"
      var tabContents = document.querySelectorAll('.card-body');
      tabContents.forEach(function (tabContent) {
        tabContent.style.display = 'none';
      });

      // Muestra el div con el ID proporcionado
      var selectedTab = document.getElementById(tabId);
      if (selectedTab) {
        selectedTab.style.display = 'block';
      }
      if (tabId == 'div-cursos') {
        var tab = document.getElementById('tab-cursos');
        tab.className = tab.className.replace('nav-link active', 'nav-link', 'nav-link',);
        var tab2 = document.getElementById('tab-saldos');
        tab2.className = tab.className.replace('nav-link', 'nav-link active', 'nav-link');
        var tab3 = document.getElementById('tab-tareas');
        tab3.className = tab.className.replace('nav-link', 'nav-link', 'nav-link active');
      } else if(tabId == 'div-pagos'){
        var tab = document.getElementById('tab-saldos');
        tab.className = tab.className.replace('nav-link active', 'nav-link', 'nav-link');
        var tab2 = document.getElementById('tab-cursos');
        tab2.className = tab.className.replace('nav-link', 'nav-link active', 'nav-link');
        var tab3 = document.getElementById('tab-tareas');
        tab3.className = tab.className.replace('nav-link', 'nav-link', 'nav-link active');
      }
      else{
        var tab = document.getElementById('tab-tareas');
        tab.className = tab.className.replace( 'nav-link', 'nav-link active','nav-link');
        var tab2 = document.getElementById('tab-cursos');
        tab2.className = tab.className.replace('nav-link active','nav-link',  'nav-link');
        var tab3 = document.getElementById('tab-saldos');
        tab3.className = tab.className.replace('nav-link active','nav-link', 'nav-link');
      }
    },
    async sendEmailBienvenida(nombre_curso) {
      console.log("curso param", nombre_curso);
      const post_data = {
        NOMBRE_CURSO: nombre_curso, //webinars y congreso
        //FECHA_INICIO: this.fecha_inicio //solo webinars de momento
      };
      let template = this.es_congreso ? "bienvenida-congreso" : "bienvenida";
      const respEmail = await axios.post(
        `${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=` + this.email + `&template=${template}`,
        post_data);
      //console.log(respEmail);
      if (respEmail.data.response === 'success') {
        Swal.fire({
          title: "¡Excelente!",
          text: "Se ha enviado el correo de bienvenida al usuario",
          icon: "success",
          comfirmButtonText: "Ok"
        });

      }
    },
    async disableCurso(id_curso, estado) {
      let nuevo_estado = estado === 0 ? 1 : 0;
      let put_data = {
        ID_WEBINAR: id_curso,
        ID_USUARIO: this.usuario_id,
        ESTADO: nuevo_estado
      }      
      console.log(put_data);
      let response = await axios.post(`${GLOBAL_APISERVER}/private/webinars/archivar_webinar/`, put_data);
      if (response.data.response === "success") {
        console.log("response", response);
        let mensaje = nuevo_estado === 0 ? "Curso habilitado" : "Curso deshabilitado";

        Swal.fire({
          title: "¡Excelente!",
          text: mensaje,
          icon: "success",
          confirmButtonText: "Ok"
        }).then((result) => {
          if (result.isConfirmed) {
            location.reload();
          }
        })
      } else {
        Swal.fire({
          title: "Error",
          text: "Error al deshabilitar el curso para el usuario",
          icon: "error",
          comfirmButtonText: "Ok"
        });
      }      
    }
  }
})
