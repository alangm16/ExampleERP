axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['global_reposerver'] = global_reposerver;

axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
  el: '#vue-clasesactivas',
  data: {
    id_clase: '',
    id_fecha: '',
    titulo_clase: '',
    titulo_curso: '',
    tareas: [],
    documentos: [],
    documentoSeleccionado: '',
    documentoSeleccionadoUrl: '',
    documentoSeleccionadoOffice: '',
    tareaSeleccionada: [],
    activeTab: 'documentos',    
    documento_pdf: null,
    pdfs_cargados: [],
    nombre_documento_pdf: null,
    sessionData: {},
    tarjetaSeleccionada: null,
    tarjetaTareaSeleccionada: null,
    videos: [],
    tarjetaVideoSeleccionado: null,
    videoSeleccionadoUrl: '',
    //videoSeleccionado: null
    
  },
  created() {
    this.checkSessionData();
  },
  mounted: async function () {

    const urlParams = new URLSearchParams(window.location.search);
    this.id_clase = urlParams.get('id_clase');
    this.id_fecha = urlParams.get('id_fecha');
    this.titulo_clase = urlParams.get('titulo_clase');
    
    this.titulo_curso = urlParams.get('curso');
    // await this.obtener_tareas_documentos();   
    
    
  },
  methods: {

    checkSessionData: async function() {
        if (window.sessionData) {          
          this.sessionData = window.sessionData;
          await this.obtener_tareas_documentos();
          await this.obtener_grabaciones(); 
          this.goToTarea()
        } else {
          setTimeout(this.checkSessionData, 100); // Vuelve a verificar en 100ms
      }
    },

    async obtener_tareas_documentos() {
      const resCursos = await axios.get(global_apiserver + "/public/webinars/cursos/clases/tareas_documentos/?id_clase=" + this.id_clase + "&id_alumno=" + this.sessionData.usuario.ID_USUARIO);
      if (resCursos.data.response === 'success') {
        this.tareas = resCursos.data.data.tareas;
        this.documentos = resCursos.data.data.documentos;
        this.precargar_documentos();  //Pre-carga de pdfs después de obtener tareas/documentos
      }else{
        Swal.fire({
          icon: resCursos.data.response,
          title: resCursos.data.title,
          text: resCursos.data.message
      })
      }

      let conteo_pendientes = 0;
      
      await this.tareas.forEach((tarea, index) => {          
                  
          let fecha = new Date(tarea.FECHA_ENTREGA);                
      
          const meses = [
            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
          ];
          
          let dia = fecha.getDate();      
          let nombreMes = meses[fecha.getMonth()];      
          let año = fecha.getFullYear();
          
          fecha = `${dia+1} de ${nombreMes} de ${año}`;      
          tarea.FECHA_ENTREGA = fecha;

          let now = new Date();

          let dia1 = now.getDate();      
          let nombreMes1 = meses[now.getMonth()];      
          let año1 = now.getFullYear();

          now = `${dia1} de ${nombreMes1} de ${año1}`; 

          if((now == fecha || now > fecha) && !tarea.ENTREGADA){
            tarea.URGENCIA = true;  
            conteo_pendientes ++;            
          }
          else{
            tarea.URGENCIA = false;  
          }          
    
          let hora = tarea.HORA_ENTREGA;      
          let [horaCompleta, minutos] = hora.split(':');
    
          tarea.HORA_ENTREGA = horaCompleta + ':' + minutos;

          if(conteo_pendientes > 0){
            Swal.fire("¡Que no se te pase!", "Tienes " + conteo_pendientes + " tarea(s) pendiente(s) por entregar.", "warning");
          }
        
      });

    },

    async obtener_grabaciones(){
      const recursosVideos = await axios.get(global_apiserver + "/public/webinars/cursos/grabaciones/?id_clase=" + this.id_clase);
      this.videos = recursosVideos.data.data;
      console.log(this.videos)
      
    },

    visualizar_grabaciones: async function(index, video){
      if(this.tarjetaVideoSeleccionado == index){
        this.tarjetaVideoSeleccionado = null;
        this.videoSeleccionadoUrl = '';
      }else {
        this.tarjetaVideoSeleccionado = index;  // Alamcena el índice de la tarjeta seleccionada
        this.videoSeleccionadoUrl = video.ENLACE;
        console.log(videoSeleccionadoUrl);
      }
      this.vaciarInput();
    },

    visualizar_tarea: async function(index, tarea){
      if(this.tarjetaTareaSeleccionada === index){  // Si se selecciona el mismo indice, la tarjeta se contrae
        this.tarjetaTareaSeleccionada = null;
      }
      else {
        this.tarjetaTareaSeleccionada = index;  // Alamcena el índice de la tarjeta seleccionada
        this.tareaSeleccionada = tarea;        
      }      
      this.vaciarInput();
    },

    visualizar_documento: async function(index, document) {  
      var extension = document.toLowerCase();
      var esDocumentoOffice = /\.(docx|pptx|xlsx)$/i.test(extension);
      var esPDF = /\.pdf$/i.test(extension);
      var esImagen = /\.(png|jpg|jpeg)$/i.test(extension);
      var esEnlaceExterno = /^https?:\/\//i.test(extension);

      if(esEnlaceExterno){
        window.open(document);  //Si es enlace, se abre en una nueva pestaña y no hace nada más
        return;
      }

      if(this.tarjetaSeleccionada === index){
        //Si la tarjeta ya está seleccionada, se contrae
        this.tarjetaSeleccionada = null;
        this.documentoSeleccionado = ' ';
        this.documentoSeleccionadoOffice = ' ';
      }
      else {
        //Si la tarjeta no está, seleccionada se expande
        this.tarjetaSeleccionada = index;  // Almacena el índice de la tarjeta seleccionada
    
        if (esDocumentoOffice) {
          this.documentoSeleccionado = '';
          this.documentoSeleccionadoOffice = `https://view.officeapps.live.com/op/embed.aspx?src=${global_reposerver + '/public/' + document}`;
          this.documentoSeleccionadoUrl = global_reposerver + '/public/' + document;
          // console.log('isOffice: ', esDocumentoOffice);
          // console.log('link Office: ', this.documentoSeleccionadoOffice);
          // console.log('url: ', this.documentoSeleccionadoUrl);
        } else if (esPDF) {
          this.documentoSeleccionadoOffice = '';
          // this.documentoSeleccionado = `https://docs.google.com/gview?url=${global_reposerver + '/public/' + document}&embedded=true`; //Carga el Google Docs Viewer, incluido en vista móvil y desktop, recomendable únicamente en vista móvil
          //this.documentoSeleccionado = global_reposerver + '/public/' + document;   //Solo es el link del documento pdf   
          const idx = this.pdfs_cargados.findIndex((element) => element.DOC == document);
          this.documentoSeleccionado = this.pdfs_cargados[idx].SRC;
          this.documentoSeleccionadoUrl = global_reposerver + '/public/' + document;
          //console.log('link pdf: ', this.documentoSeleccionado);
          // console.log(esPDF);
        } else if(esImagen) {
          this.documentoSeleccionadoOffice = '';
          this.documentoSeleccionado = global_reposerver + '/public/' + document;      
          this.documentoSeleccionadoUrl = this.documentoSeleccionado;
        }
      }
    },

    precargar_documentos: function(){
      this.pdfs_cargados = this.documentos.map((doc, index) => {
        if(/\.pdf$/i.test(doc.DOCUMENTO_ADJUNTO)){
          const id = `documento_${index}`;
          return {
            ID: id,
            SRC: `https://docs.google.com/gview?url=${global_reposerver + '/public/' + doc.DOCUMENTO_ADJUNTO}&embedded=true`,
            DOC: doc.DOCUMENTO_ADJUNTO
          };
        }
        return null;
      }).filter(item => item !== null);
      console.log('pdfs cargados: ', this.pdfs_cargados);
    },

    abrir_documento: async function(document){
      window.open(global_reposerver + '/public/' + document);
    },

    cargarDocumento(event) {
      const file = event.target.files[0];
      if (file) {
        // Crear un FormData para enviar el archivo
        const formData = new FormData();
        formData.append('myFile', file);

        // Realizar la petición de subida
        fetch(global_apiserver + '/public/repository/upload/', {
          method: 'POST',
          headers: {
            'token': global_token,
            'sesion': GLOBAL_SESION
          },
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.response === 'ok') {
            this.documento_pdf = data.filename;
            this.nombre_documento_pdf = data.originName;            
            
            // this.editar_curso(1);
          } else {
            Swal.fire("¡Error!", data.message, "error");            
          }
        })
        .catch(error => {
          console.error('Error:', error);
          Swal.fire("¡Error!", "Error al subir el archivo", "error");          
        });
      }
    },

    entregar_tarea: async function(tarea){

      if((tarea.CALIFICACION == '1' || tarea.CALIFICACION == 1) && this.documento_pdf == null & this.nombre_documento_pdf == null){
        
        return Swal.fire({
            icon: 'warning',
            title: '¡Entrega vacía!',
            text: 'Esta tarea requiere de una entrega.'
        });

      }

      let send_data = {
          ID_TAREA: tarea.ID,
          DOCUMENTO_ADJUNTO: this.documento_pdf,
          NOMBRE_DOCUMENTO: this.nombre_documento_pdf,
          ID_USUARIO: this.sessionData.usuario.ID_USUARIO
      };

      await axios.post(global_apiserver + '/public/webinars/cursos/clases/post_tarea/', send_data)
      .then(function(response) {
          if (response.data.response == "success") {
              Swal.fire("¡Excelente!", "Tarea entregada con éxito", "success")
              .then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                }
              })              
          }
          else{
              Swal.fire("¡Error!", "Error al entregar la tarea, porfavor intente de nuevo", "error");              
          }
      })
      .catch(function(error){
          console.log(error);
      });

    },

    vaciarInput(){      
      this.$refs.fileInput.value = '';
    },
    async goToTarea(){
      if(localStorage.getItem("tarea")){
        let tarea = JSON.parse(localStorage.getItem("tarea"))
        document.getElementById("tarea_tab").click()
        document.getElementById("tarea-"+tarea.ID_TAREA).click()
        localStorage.removeItem("tarea")
      }
    }

  }
});