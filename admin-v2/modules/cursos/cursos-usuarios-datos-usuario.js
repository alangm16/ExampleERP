axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var detallesUsuario = new Vue({
  el: '#detallesUsuario',
  data: {
    usuario_id: '',
    nombre_curso: '',
    fecha_inicio: '',
    creditos: 0,
    porcentaje_barra: 0,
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
    grado_estudios: '',
    instituto: '',
    estado: '',
    sexo: '',
    table: {},
    pagos: [],
    creditos_extra: 0,
    fundacion: true
  },
  watch: {
    setUserData: {
      handler: 'getDetallesUsuario',
      immediate: true
    }
  },
  mounted: function(){
    let th = this;
    this.getCursosPagos();
    this.getCursosInscrito();
    th.getTareas();
    this.checkInstancia();
    $("#datatable-cursos").on("click", ".disable-curso", function() {
      let idDetalle = $(this).data("key");
      console.log(idDetalle);
      let archivado = $(this).data("archivado");
      let action = archivado === 0 ? "disable" : "enable"; // Determinar si se está deshabilitando o habilitando el curso      
      th.prueba(idDetalle, action, archivado);
    });
  },
  methods: {
    checkInstancia: async function() {
      let response = await axios.get(`${GLOBAL_APISERVER}/private/cursos/check_instancia/`);
      if (response.data.data.NOMBRE == 'Fundación Cuentos') {
        this.fundacion = true;
        this.showTab('div-info'); // Hace que "Información" sea la pestaña predeterminada
      } else {
        this.fundacion = false;
        this.showTab('div-pagos'); // Otra pestaña como predeterminada si no es "Fundación Cuentos"
      }
    },    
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
    async disableCurso(id_curso, estado) {
      let nuevo_estado = estado === 0 ? 1 : 0;
      let put_data = {
        ID_CURSO: id_curso,
        ID_USUARIO: this.usuario_id,
        ESTADO: nuevo_estado
      }           
      console.log(put_data);
      let response = await axios.post(`${GLOBAL_APISERVER}/private/cursos/archivar_curso/`, put_data);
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
    },
    getDetallesUsuario: function(){
      let th = this;
   
      // Primera llamada para obtener la información básica y para las pestañas "Pagos", "Cursos" y "Tareas"
      axios
        .get(GLOBAL_APISERVER + `/private/webinars/usuario/?id=${id}`)
        .then(async response => {
          let usuario = response.data.data;
          th.usuario = usuario[0];
          
          this.usuario_id = th.usuario.ID;
          th.usuario_id_publico = th.usuario.ID_USUARIO_PUBLICO;
   
          if (th.usuario.APELLIDO == null || th.usuario.APELLIDO.length == 0){
            th.nombre = th.usuario.NOMBRE;
          } else {
            th.nombre = th.usuario.NOMBRE + ' ' + th.usuario.APELLIDO;
          }
   
          th.email = th.usuario.EMAIL;
          th.telefono = th.usuario.TELEFONO;
          th.birthdate = th.usuario.FECHA_NACIMIENTO || 'NA';
   
          th.edit_nombre = th.usuario.NOMBRE;
          th.edit_apellido = th.usuario.APELLIDO;
          th.edit_email = th.usuario.EMAIL;
          th.edit_telefono = th.usuario.TELEFONO;
          th.edit_birthdate = th.usuario.FECHA_NACIMIENTO;
   
          // Cálculo de créditos y porcentaje de certificación
          this.getCreditosUsuario(this.usuario_id).then(creditos => {
            th.creditos = creditos;
            th.porcentaje_barra = (th.creditos / 30) * 100;
            th.porcentaje_barra = th.porcentaje_barra.toFixed(2) + '%';
          });
   
          this.getCreditosExtra(this.usuario_id);
        })
        .catch(function (error) {
          console.log("Error al obtener detalles del usuario:", error);
        });
   
      // Segunda llamada a la API para obtener los datos adicionales para la nueva pestaña
      axios
        .get(GLOBAL_APISERVER + `/private/webinars/usuario_detallado/?id=${id}`)
        .then(async response => {
          if (response.data.response === "success") {
            let usuario = response.data.data;
            console.log(usuario);
   
            // Asignación de datos adicionales para la nueva pestaña
            th.grado_estudios = usuario[0].GRADO_ESTUDIOS || 'No especificado';
            th.instituto = usuario[0].INSTITUTO || 'No especificado';
            th.estado = usuario[0].ESTADO || 'No especificado';
            th.sexo = usuario[0].SEXO || 'No especificado';
          } else {
            console.log("Error en la respuesta de la API para usuario_detallado: ", response.data.message);
          }
        })
        .catch(function (error) {
          console.log("Error al obtener los datos adicionales del usuario:", error);
        });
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
    getCursosPagos: async function() {
      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });
    
      await axios.get(GLOBAL_APISERVER + `/private/cursos/pagos/usuario/?id=${id}`)
        .then(response => {
          console.log("response getCursosPagos", response);
          let pagos = response.data.data
          this.table = $('#datatable-pagoss').DataTable({
            responsive: true,
            data: pagos,
            buttons: [
              'print',
              'copyHtml5',
              'excelHtml5',
              'csvHtml5',
              'pdfHtml5',
            ],
            columns: [
              {data: 'ID'},
              {data: 'TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
              {data: 'TIPO_DE_PAGO'},
              {data: 'STATUS' },
              {data: 'NOMBRE'},
              {
                data: 'FECHA_CREACION', 
                render: function(data){
                  return `<p  class="text-center"> ${moment(data).format("DD/MM/YYYY")} </p>`;
                }
              },
            ],
            order: [],
            language: {
              processing:     "Procesando...",
              search:         "Buscar",
              lengthMenu:     "Mostrar _MENU_ pagos",
              info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ pagos en total  ",
              infoEmpty:      "No se encontraron pagos",
              infoFiltered:   "(Se encontraron _TOTAL_ pagos)",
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
    },
    getCursosInscrito: async function() {
      // Guarda una referencia a "this"
      var th = this;
    
      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'
      });
    
      await axios
      .get(GLOBAL_APISERVER + `/private/cursos/pagados/usuario/?id=${id}`)
      .then(response => {
        let cursos = response.data.data
        console.log("cursos",cursos);
        
        // Asigna la tabla a la propiedad "table" del objeto Vue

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
            {data: 'ID'},
            {data: 'NOMBRE'},
            // {
            //   data: 'RESUMEN',
            //   render: function(data) {
            //     return `<div style="max-width: 200px; white-space: normal; word-wrap: break-word;">${data}</div>`;
            //   }
            // },
            {
              data: 'FECHA_CREACION', 
              render: function(data){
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
                return  `
                <div style="display: flex; justify-content: center; align-items: center;">
                  <a class="btn btn-light btn-hover-primary send-email-link d-inline-block text-center" style="width: 40px; height: 40px; line-height: 20px;" title="Correo bienvenida">
                    <i class="flaticon2-mail text-primary" style="vertical-align: middle; font-size: 20px;"></i>
                  </a>
                  <a class="btn btn-light btn-hover-primary disable-curso d-inline-block text-center" data-key="${full.ID}" data-archivado="${full.ARCHIVADO}" style="width: 40px; height: 40px; line-height: 20px;" title="${disableTitle}">
                    <i class="${disableIcon} text-primary" style="vertical-align: middle; font-size: 20px;"></i>
                  </a>
                </div>`;
              }
            }
          ],
          order: [],
          language: {
            processing:     "Procesando...",
            search:         "Buscar",
            lengthMenu:     "Mostrar _MENU_ cursos",
            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ cursos en total  ",
            infoEmpty:      "No se encontraron cursos",
            infoFiltered:   "(Se encontraron _TOTAL_ cursos)",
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
      });

      $(document).on('click', '.send-email-link', function(event) {
        event.preventDefault();
        var row = $(this).closest('tr');
        console.log("table", th.table); // Usa "self" en lugar de "this"
        var data = th.table.row(row).data();
        console.log("data", data);
        var nombre_curso = data.NOMBRE;
        detallesUsuario.sendEmailBienvenida(nombre_curso);
      });

    },
    getTareas: async function () {
      let th = this;

      KTApp.blockPage({
        overlayColor: '#000000',
        state: 'primary',
        message: 'Procesando...'

      })
      await axios.get(GLOBAL_APISERVER + `/private/cursos/evidencias-por-usuario/?id=${id}`)
      .then(response => {
        let evidencias = response.data.data;

        //console.log('evidencias: ', evidencias);
        //console.log('link: ',response.data.data.ARCHIVO);

        th.table = $('#datatable-tareas').DataTable({
          responsive: true,
          data: evidencias,
          buttons: [
            'print',
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5',
          ],
          columns: [
            {data: 'ID'},
            {data: 'CLASE'},
            {data: 'MODULO'},
            {data: 'CURSO'},
            {
              data: 'FECHA_CREACION',
              render: function(data){
                return `<p> ${moment(data).format("DD/MM/YYYY")} </p>`;
              }
            },
            {
              data: 'ARCHIVO',          
              render: function(data){
                if(data != '' && data != null){
                  return `<a href="${GLOBAL_REPOSERVER + '/public/' + data}" target="_blank" class="btn btn-light btn-hover-primary d-inline-block text-center" style="width: 40px; height: 40px; line-height: 20px;" title="Descargar archivo" download> <i class="fas fa-file-pdf text-primary"></i></a>`
                }
                else
                {
                  return `<button class="btn btn-light d-inline-block text-center" style="width: 40px; height: 40px; line-height: 20px; cursor: not-allowed;" title="Sin archivo disponible" disabled> <i class="fas fa-file-pdf text-muted"></i></button>`;
                }
              }
            }
          ],
          order: [],
          language: {
            processing:     "Procesando...",
            search:         "Buscar",
            lengthMenu:     "Mostrar _MENU_ tareas",
            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ cursos en total  ",
            infoEmpty:      "No se encontraron tareas",
            infoFiltered:   "(Se encontraron _TOTAL_ tareas)",
            infoPostFix:    "",
            loadingRecords: "Cargando registros",
            zeroRecords:    "No se encontraron registros",
            emptyTable:     "No se encontraron registros",
            aria: {
              sortAscending:  ":orden ascendente",
              sortDescending: ":orden descendente"
            } 
          },
        })
        KTApp.unblockPage();
      })
      .catch(function (error) {
        console.log(error);
        KTApp.unblockPage();
      })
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
    async recuperarContrasena(){
      await axios.get(GLOBAL_APISERVER + '/private/usuarios/recuperapass/usuario/publicos/?email=' + this.email)
      .then(response => {
        if(response.data != null){
          Swal.fire({
            title: "¡Excelente!",
            text: "Se te ha enviado un correo para recuperar tu contraseña",
            icon: "success",
            comfirmButtonText: "Ok"});
                
            }else{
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
      // Tabs de las tablas
      let tab = document.getElementById('tab-pagos');
      let tab2 = document.getElementById('tab-cursos');
      let tab3 = document.getElementById('tab-tareas');
      let tab4 = document.getElementById('tab-info'); // Nueva pestaña "Información"
    
      // Oculta todos los divs con clase "card-body"
      let tabContents = document.querySelectorAll('.card-body');
      tabContents.forEach(function(tabContent) {
        tabContent.style.display = 'none';
      });
    
      // Muestra el div con el ID proporcionado
      let selectedTab = document.getElementById(tabId);
      if (selectedTab) {
        selectedTab.style.display = 'block';
      }
    
      // Restablece las clases de todas las pestañas y activa solo la seleccionada
      if(tabId === 'div-pagos') {
        tab.className = 'nav-link active';
        tab2.className = 'nav-link';
        tab3.className = 'nav-link';
        tab4.className = 'nav-link';
      } else if(tabId === 'div-cursos') {
        tab.className = 'nav-link';
        tab2.className = 'nav-link active';
        tab3.className = 'nav-link';
        tab4.className = 'nav-link';
      } else if(tabId === 'div-tareas') {
        tab.className = 'nav-link';
        tab2.className = 'nav-link';
        tab3.className = 'nav-link active';
        tab4.className = 'nav-link';
      } else if(tabId === 'div-info') { // Nueva condición para la pestaña "Información"
        tab.className = 'nav-link';
        tab2.className = 'nav-link';
        tab3.className = 'nav-link';
        tab4.className = 'nav-link active';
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
          `${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=`+this.email+`&template=${template}`,
      post_data);
      //console.log(respEmail);
      if(respEmail.data.response === 'success') {
        Swal.fire({
          title: "¡Excelente!",
          text: "Se ha enviado el correo de bienvenida al usuario",
          icon: "success",
          comfirmButtonText: "Ok"});
              
      }
    },
  }
})