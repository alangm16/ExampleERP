axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests
var app = new Vue({
  el: "#vue-content",
  data: {
    id_cuestionario: null,
    secciones: {},
    secciones_proyecto: {},
    select_seccion: {},
    nueva_seccion: {
      nombre: "",
      orden: 0,
      tipo: "simple",
    },
    preguntas: {},
    index: 0,
    nueva_pregunta: [
      {
        concepto: "",
        pregunta: "",
        tipo: "input",
        seccion: "",
      },
    ],
  },

  mounted: function () {
    const url = window.location.href;
    const idCuestionario = url.split("=")[3];
    this.id_cuestionario = idCuestionario;
    // console.log(idCuestionario);

    this.getSecciones();
  },
  computed: {
    options() {
      // Generar las opciones según la longitud de la variable cuestionarios
      const keys = Object.keys(this.secciones);
      // Verificar si el objeto está vacío
      if (keys.length === 0) {
        return ['0']; // Devolver una opción con valor "0"
      }
      return keys.reverse();
    },
  },
  methods: {
    guardarCuestionario: function () {
      const data = {
        ID_CUESTIONARIO: this.id_cuestionario,
        SECCIONES: this.secciones,
        NUEVAS_PREGUNTAS: this.nueva_pregunta.reduce((acc, item) => {
          acc[item.concepto] = item;
          return acc;
        },{})
      }


        axios.post(GLOBAL_APISERVER + "/private/leconsultoria/create/preguntas-kardex/", data)
        .then( response => {
            Swal.fire({
              title: "Exito!",
              text: "Se guardo el cuestionario",
              icon: "success",
              confirmButtonText: "Ok",
            }).then((result) => {
              location.reload();
            });
          }

          )
          .catch(function (error) {
            console.log(error);
          }
        );
      
    },
    showEditModal: function (seccion_ID) {
      this.select_seccion = {};
      $("#editarSeccionModal").modal("show");
      const test = Object.values(this.secciones);

      test.find((seccion) => {
        if (seccion.ID == seccion_ID) {
          this.select_seccion = seccion;
        }
      });
    },
    editarSeccion: function () {

      axios.put(GLOBAL_APISERVER + "/private/leconsultoria/update/secciones-kardex/", this.select_seccion)
      .then( response => {
          Swal.fire({
            title: "Exito!",
            text: "Se edito la seccion",
            icon: "success",
            confirmButtonText: "Ok",
          }).then((result) => {
            location.reload();
          });
        }

        )

        .catch(function (error) {
          console.log(error);
        }
      );
    
    },
    eliminarPregunta: function (pregunta_id){
      const data = {
        ID: pregunta_id
      }

      Swal.fire({
        title: "¿Estas seguro?",
        text: "No podras revertir esta accion",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Si, eliminar",
        cancelButtonText: "No, cancelar",
      }).then((result) => {
        if (result.isConfirmed) {


        axios.post(GLOBAL_APISERVER + "/private/leconsultoria/delete/preguntas-kardex/", data)
        .then( response => {
            Swal.fire({
              title: "Exito!",
              text: "Se elimino la pregunta",
              icon: "success",
              confirmButtonText: "Ok",
            }).then((result) => {
              location.reload();
            });
          }

          )
          .catch(function (error) {
            console.log(error);
          }
        );
      }
    });
  },
    agregar_cargo: function () {
      const lastItem = this.nueva_pregunta[this.nueva_pregunta.length - 1];
      const clone = { value: lastItem.value + 1 };
      this.nueva_pregunta.push(clone);
    },
    borrar_cargo: function (id) {
      let th = this;
      if (th.nueva_pregunta.length == 1) {
        Swal.fire({
          title: "Error!",
          text: "No se puede eliminar el ultimo cargo",
          icon: "error",
          confirmButtonText: "Ok",
        });

        return;
      }
      th.nueva_pregunta.splice(id, 1);
      if (th.nueva_pregunta.length === 0) {
        th.nueva_pregunta = [{ concepto: "", pregunta: "", tipo: 0 }];
      }
    },
    crearSeccion: function(){
      const post = {
        ID_CUESTIONARIO: this.id_cuestionario,
        NUEVA_SECCION: this.nueva_seccion
      }

      console.log(post);
      
      axios.post(GLOBAL_APISERVER + "/private/leconsultoria/create/secciones-kardex/", post)
      .then( response => {
          Swal.fire({
            title: "Exito!",
            text: "Se creo la seccion",
            icon: "success",
            confirmButtonText: "Ok",
          }).then((result) => {
            location.reload();
          });
        }

        )
        .catch(function (error) {
          console.log(error);
        });
    },
    getSecciones: function () {
      axios
        .get(
          // id del cuestionario
          GLOBAL_APISERVER +
            "/private/leconsultoria/proyecto/secciones-kardex/?id=" +
            this.id_cuestionario
        )
        .then(function (response) {
          const secciones_object = Object.assign({}, response.data.SECCIONES);
          app.secciones = secciones_object;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
});
