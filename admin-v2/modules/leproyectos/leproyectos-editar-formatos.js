axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
var app = new Vue({
  el: '#vue-content',
  data: {
    base: GLOBAL_PUBLIC_REPO + '/',
    vista_secciones: {},
    vista_pregutas: {},
    id: 0,
    id_acta: null,
    index: 0,
    nombre: "",
    actas: false,
    proyecto: {},
    cliente: {},
    activos: {},
    acta: { "CC": "" },
    fecha: "",
    dia: '',
    mes: '',
    year: '',
    hora: '',
    id_proyecto: null,
    organigrama: {},
    items: [{ cargo_nuevo: "", personal_nuevo: "", personal_apellidos: "", personal_email: "", personal_telefono: "", value: 0 }],
    imagenes: [],
    respuestas: [],
    bloqueo_auto_cc: false,
    cantidad_fotos: 4

  },
  watch: {
    acta: {
      handler() {
        if (!this.bloqueo_auto_cc) {
          const tipo = this.proyecto.ID_TIPO_ACTA_CONSTITUTIVA;
          let campos = [];

          if (tipo == 1 || tipo == '1') {
            campos = [
              this.acta.RESPONSABLE,
              this.acta.R_SUPLENTE,
              this.acta.COORDINADOR,
              this.acta.C_SUPLENTE,
              this.acta.JEFE_EDIFICIO,
              this.acta.J_E_SUPLENTE,
              this.acta.JEFE_PISO,
              this.acta.J_P_SUPLENTE,
              this.acta.JEFE_AUXILIOS,
              this.acta.J_A_SUPLENTE,
              this.acta.JEFE_PREVENCION,
              this.acta.PREVENCION_SUPLENTE,
              this.acta.JEFE_EVACUACION,
              this.acta.EVACUACION_SUPLENTE,
              this.acta.JEFE_BUSQUEDA,
              this.acta.J_B_SUPLENTE,
              this.acta.JEFE_MULTI,
              this.acta.J_M_SUPLENTE
            ];
          } else if (tipo == 2 || tipo == '2') {
            campos = [
              this.acta.RESPONSABLE,
              this.acta.R_SUPLENTE,
              this.acta.COORDINADOR,
              this.acta.C_SUPLENTE,
              this.acta.JEFE_EDIFICIO,
              this.acta.J_E_SUPLENTE,
              this.acta.JEFE_PISO,
              this.acta.J_P_SUPLENTE,
              this.acta.JEFE_AUXILIOS,
              this.acta.J_A_SUPLENTE,
              this.acta.JEFE_PREVENCION,
              this.acta.PREVENCION_SUPLENTE,
              this.acta.JEFE_EVACUACION,
              this.acta.EVACUACION_SUPLENTE,
              this.acta.JEFE_BUSQUEDA,
              this.acta.J_B_SUPLENTE,
              this.acta.JEFE_MULTI,
              this.acta.J_M_SUPLENTE,
              this.acta.JEFE_MULTI,
              this.acta.J_M_SUPLENTE
            ];
          }

          // Filtra valores vacíos, nulos, undefined o "0"
          const valores_filtrados = campos.filter(
            valor => valor && valor !== "0" && valor !== 0
          );

          // Asigna solo si hay valores, de lo contrario deja acta.CC vacío (undefined o "") y agrega ( . ) final
          this.acta.CC = valores_filtrados.length > 0 ? `${valores_filtrados.join(', ')}.` : '';
        }
      },
      deep: true
    }
  },





  mounted: async function () {
    let th = this;
    this.id = id;
    this.id_proyecto = id_proyecto;
    this.verificar_acta();
    this.obtener_organigrama();

    // console.log("ID: ", this.id);
    // console.log("ID Proyecto: ", this.id_proyecto);
    // console.log("Proyecto: ", typeof(this.proyecto));
    // console.log("Cliente: ", typeof(this.cliente));

    //obtener dia de hoy ff dd

    var d = new Date();
    // yy mm dd


    this.fecha = d.getFullYear() + "-" + (d.getMonth() + 1 > 10 ? d.getMonth() + 1 : "0" + (d.getMonth() + 1)) + "-" + (d.getDate() > 10 ? d.getDate() : "0" + d.getDate());
    var day = d.getDate();
    var month = d.getMonth() + 1;
    var year = d.getFullYear();
    this.dia = day;
    //mes de numero a texto
    if (month == 1) {
      this.mes = "Enero";
    }
    if (month == 2) {
      this.mes = "Febrero";
    }
    if (month == 3) {
      this.mes = "Marzo";
    }
    if (month == 4) {
      this.mes = "Abril";
    }
    if (month == 5) {
      this.mes = "Mayo";
    }
    if (month == 6) {
      this.mes = "Junio";
    }
    if (month == 7) {
      this.mes = "Julio";
    }
    if (month == 8) {
      this.mes = "Agosto";
    }
    if (month == 9) {
      this.mes = "Septiembre";
    }
    if (month == 10) {
      this.mes = "Octubre";
    }
    if (month == 11) {
      this.mes = "Noviembre";
    }
    if (month == 12) {
      this.mes = "Diciembre";
    }
    this.year = year;
    this.hora = d.getHours() + ":" + d.getMinutes();

  },
  methods:
  {
    guardarActa: function () {
      let postdata = {
        ...this.acta
      };

      localStorage.setItem("coordinador_nombre", this.acta.COORDINADOR);
      
      for (let key in this.activos) {

        const value = postdata[key]?.toString().trim();
        
        if (!value) {
          toastr.warning(`Complete los campos faltantes`, 'WARNING');
          return;
        }

        if (value === "0") {
          toastr.warning("Los campos no pueden tener un valor númerico", 'WARNING');
          return;
        }

        postdata[key] = value;
      }

      if (this.id_acta != null) {
        axios.put(GLOBAL_APISERVER + "/public/leconsultoria/acta_le/?id=" + this.id_acta, postdata)
          .then(response => {
            if (response.data.response === 'success') {
              swal.fire(
                {
                  title: 'Guardado',
                  text: 'Acta actualizada correctamente.',
                  icon: 'success',
                  confirmButtonText: 'Ok'
                }).then((result) => {
                  if (result.value) {
                    this.location.reload();
                  }
                });
            }
            else {
              swal.fire(
                {
                  title: '¡Error!',
                  text: response.data.message,
                  icon: 'error',
                  confirmButtonText: 'Ok'
                });
            }
          });
      }
      else {
        axios.post(GLOBAL_APISERVER + "/public/leconsultoria/acta_le/?id=" + this.id_proyecto, postdata).then(response => {
          if (response.data.response === 'success') {
            swal.fire(
              {
                title: 'Guardado',
                text: 'Se ha guardado correctamente',
                icon: 'success',
                confirmButtonText: 'Ok'
              }).then((result) => {
                if (result.value) {
                  this.location.reload();
                }
              });
          }
          else {
            swal.fire(
              {
                title: '¡Error!',
                text: response.data.message,
                icon: 'error',
                confirmButtonText: 'Ok'
              });
          }
        });
      }
    },

    abrir_modal: async function (preguntas) {

      this.preguntas = preguntas;

      await this.preguntas.forEach((pregunta, index) => {
        if (pregunta.RESPUESTA != "") {
          this.cantidad_fotos--;
        }
      });

      if (this.cantidad_fotos == 0) {
        return TransformStream.error("No es posible cargar más imagenes");
      }

      if (Dropzone.instances && Dropzone.instances.length > 0) {
        Dropzone.instances.forEach(instance => {
          instance.destroy();
        });
      }

      $('#kt_dropzone_2').dropzone({
        url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
        paramName: "myFile", // The name that will be used to transfer the file
        maxFiles: app.cantidad_fotos,
        maxFilesize: 10, // MB
        addRemoveLinks: true,
        headers: {
          "token": GLOBAL_TOKEN,
          "sesion": GLOBAL_SESION
        },
        acceptedFiles: "image/*",
        success: function (file, response) {
          console.log(response);
          if (response.response === "ok") {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'danger',
              message: 'Por favor Espera...'
            });
            try {
              preguntas.forEach((pregunta, index) => {
                if (pregunta.RESPUESTA == "") {
                  app.preguntas[index].RESPUESTA = response.filename;
                  throw new Error('Coincidencia encontrada.');
                }
              });
            } catch (error) {
              if (error.message !== 'Coincidencia encontrada.') {
              }
            }
            app.imagenes.push(response.filename);

          } else {

          }
          KTApp.unblockPage();
        },
        init: function () {
          var e = this;
          $("#clear-dropzone").on("click", function () {
            e.removeAllFiles()
          }),
            this.on("sending", function (file, xhr, formData) {
              //formData.append("id_sitio", id_sitio);

            })
        }
      });
      $("#modal-subir-fotos").modal("show");

    },
    borrar_foto: async function (preguntas, j) {
      Swal.fire({
        title: '¿Estas seguro que deseas borrar esta imagen?',
        text: 'Los cambios no se verán reflejados hasta dar click en el botón guardar.',
        icon: 'warning',
        type: 'succes',
        showCancelButton: true,
        confirmButtonText: 'Ok'
      }).then((result) => {
        if (result.value) {
          preguntas[j].RESPUESTA = "";
        }
      });

    },
    verificar_acta: function () {
      let th = this;
      axios.get(GLOBAL_APISERVER + "/private/leconsultoria/actas/?id=" + this.id)
        .then(response => {
          // console.log("Response: ", response.data);
          if (response.data.idproyecto.ID_PROYECTO) {
            this.id_proyecto = response.data.idproyecto.ID_PROYECTO;
          }
          this.actas = response.data.data.existe;
          if (this.actas == false) {
            th.obtener_datos_secciones();
            // console.log("falso");
          } else if (this.actas == true) {
            // console.log("true");
            th.obtener_datos_proyecto();
          }
        });
    },
    obtener_datos_secciones: function () {
      let th = this;
      let questions;
      let respuestas;

      axios.get(GLOBAL_APISERVER + "/private/leconsultoria/proyecto/secciones/?id=" + this.id)
        .then(response => {
          this.vista_secciones = response.data.SECCIONES;

          // ⬇️ DIRECTORIO DE LA UNIDAD INTERNA
          this.vista_secciones.forEach(seccion => {
            if (
              seccion.TIPO === "multiple" &&
              seccion.NOMBRE &&
              seccion.NOMBRE.toUpperCase().includes("DIRECTORIO DE LA UNIDAD INTERNA") &&
              Array.isArray(seccion.PREGUNTAS)
            ) {
              seccion.PREGUNTAS.forEach(pregunta => {
                if (!pregunta.RESPUESTA || pregunta.RESPUESTA.trim() === "") {
                  const concepto = pregunta.CONCEPTO.toUpperCase();
                  const campo_acta = concepto.replace("REGISTRO ", "").trim();
                  const campos_acta = [
                    this.acta.RESPONSABLE,
                    this.acta.R_SUPLENTE,
                    this.acta.COORDINADOR,
                    this.acta.C_SUPLENTE,
                    this.acta.JEFE_EDIFICIO,
                    this.acta.J_E_SUPLENTE,
                    this.acta.JEFE_PISO,
                    this.acta.J_P_SUPLENTE,
                    this.acta.JEFE_AUXILIOS,
                    this.acta.J_A_SUPLENTE,
                    this.acta.JEFE_PREVENCION,
                    this.acta.PREVENCION_SUPLENTE,
                    this.acta.JEFE_EVACUACION,
                    this.acta.EVACUACION_SUPLENTE,
                    this.acta.JEFE_BUSQUEDA,
                    this.acta.J_B_SUPLENTE
                  ];
                  const index = parseInt(campo_acta) - 1;
                  if (campos_acta[index]) {
                    pregunta.RESPUESTA = campos_acta[index];
                  }
                }
              });
            }
          });

          // ⬇️ RELACIÓN DE PERSONAL CAPACITADO
          this.vista_secciones = this.vista_secciones.map(seccion => {
            if (
              seccion.TIPO === "multiple" &&
              seccion.NOMBRE &&
              seccion.NOMBRE.toUpperCase().includes("RELACIÓN DE PERSONAL CAPACITADO") &&
              Array.isArray(seccion.PREGUNTAS)
            ) {
              const conceptosUnicos = new Set();
              seccion.PREGUNTAS = seccion.PREGUNTAS.filter(p => {
                console.log("Pregunta: ", p);
                const concepto = (p.CONCEPTO || "").toUpperCase().replace(/\s+/g, " ").trim();
                const match = concepto.match(/^REGISTRO DE PERSONAL (\d{1,2})$/);
                if (match) {
                  const num = parseInt(match[1]);
                  if (num >= 1 && num <= 18 && !conceptosUnicos.has(concepto)) {
                    conceptosUnicos.add(concepto);
                    return true;
                  }
                }
                return false;
              });
              seccion.PREGUNTAS.sort((a, b) => {
                const getNum = str => parseInt((str.CONCEPTO || "").match(/\d+/)?.[0] || 0);
                return getNum(a) - getNum(b);
              });
            }
            return seccion;
          });
          this.vista_secciones.forEach(seccion => {
            if (Array.isArray(seccion.PREGUNTAS)) {
              seccion.PREGUNTAS.forEach(grupo => {
                grupo.forEach(pregunta => {
                  const preguntaNombre = (pregunta.PREGUNTA || pregunta.ETIQUETA || "").toUpperCase();
                  if (
                    preguntaNombre.includes("USO Y MANEJO DE EXTINTORES") ||
                    preguntaNombre.includes("PRIMEROS AUXILIOS") ||
                    preguntaNombre.includes("EVALUACIÓN Y RESGUARDO") ||
                    preguntaNombre.includes("EVACUACIÓN Y RESGUARDO") ||
                    preguntaNombre.includes("BÚSQUEDA Y RESCATE")
                  ) {
                    pregunta.TIPO = "Date"; // Forzar tipo fecha
                  }
                });
              });
            }
          });



          // ⬆️ FIN BLOQUES FILTRO

          if (
            this.vista_secciones[0].CATEGORIAS[0] == "Mes de inicio" &&
            this.vista_secciones[1].CATEGORIAS[0] == "Reuniones periódicas de la UIPC"
          ) {
            for (let i = 1; i < response.data.SECCIONES.length; i++) {
              for (let j = 0; j < response.data.SECCIONES[i].CATEGORIAS.length; j++) {
                this.questions = JSON.parse(response.data.SECCIONES[i].PREGUNTAS[j][0].PREGUNTA);
                let index = Object.keys(this.questions);
                let templateBase = response.data.SECCIONES[i].PREGUNTAS[j][0];
                this.respuestas = response.data.SECCIONES[i].PREGUNTAS[j][0].RESPUESTA;
                this.respuestas = this.respuestas.split("~");
                this.respuestas.pop();

                response.data.SECCIONES[i].PREGUNTAS[j].shift();

                index.forEach(function (pregunta) {
                  let template = Object.assign({}, templateBase);
                  template.PREGUNTA = pregunta;
                  response.data.SECCIONES[i].PREGUNTAS[j].push(template);
                });

                for (let k = 0; k < this.respuestas.length; k++) {
                  if (this.respuestas !== undefined) {
                    response.data.SECCIONES[i].PREGUNTAS[j][k].RESPUESTA = this.respuestas[k];
                  } else {
                    response.data.SECCIONES[i].PREGUNTAS[j][k].RESPUESTA = "";
                  }
                }
              }
            }
          }

          for (var i = 0; i < this.vista_secciones.length; i++) {
            if (i != 0) {
              this.vista_secciones[i].STYLE = "display:none";
            } else {
              this.vista_secciones[i].STYLE = "display:block";
            }
          }
        });
    },

    sumar_index: function () {
      this.index++;
      document.getElementById("vista" + this.index).style.display = "block";
      document.getElementById("vista" + (this.index - 1)).style.display = "none";
    },
    restar_index: function () {
      this.index--;
      document.getElementById("vista" + this.index).style.display = "block";
      document.getElementById("vista" + (this.index + 1)).style.display = "none";
    },
    agregarPregunta: function () {
      let length = this.vista_secciones.length;

      this.vista_secciones[length] = this.vista_secciones[length - 1];
      this.vista_secciones = this.vista_secciones;
      this.$forceUpdate();
    },
    guardar_organigrama: function () {
      let th = this;
      let post_data = {
        ID_PROYECTO: th.id_proyecto,
        ORGANIGRAMA: th.organigrama,
      };
      axios.post(GLOBAL_APISERVER + "/private/leconsultoria/update/organigrama/", post_data)
        .then(response => {
          // console.log(response);

        }).then((result) => {
          if (result.value) {
            //window.location.href = "../inicio";
          }
        });

    },
    borrar_cargo: function (id) {
      let th = this;
      if (th.items.length == 1) {
        Swal.fire({
          title: 'Error!',
          text: 'No se puede eliminar el ultimo cargo',
          icon: 'error',
          confirmButtonText: 'Ok'
        })

        return;
      }
      th.items.splice(id, 1);
      if (th.items.length === 0) {
        th.items = [{ cargo_nuevo: "", personal_nuevo: "", value: 0 }];
      }
    },

    agregar_cargo: function () {
      const lastItem = this.items[this.items.length - 1];
      const clone = { value: lastItem.value + 1 };
      this.items.push(clone);
    },

    insert_cargo: function () {
      let post_data = {
        ID_PROYECTO: id_proyecto,
        NUEVO_CARGO: this.items,
      };

      if (Object.keys(this.items).length >= 1) {
        axios.put(GLOBAL_APISERVER + "/private/leconsultoria/insert/cargo/organigrama/", { post_data })
          .then(response => {
            // console.log(response);
          })
          .catch(error => {
            // console.log(error);
          });
      }
    },
    guardar_respuestas: function () {
      let respuestas_limpias = JSON.parse(JSON.stringify(this.vista_secciones));

      respuestas_limpias.forEach(seccion => {
        seccion.PREGUNTAS = seccion.PREGUNTAS.map(grupo => {
          if (Array.isArray(grupo)) {
            return grupo.map(p => ({
              ID: p.ID || null,
              ID_SECCIONES: seccion.ID,
              CONCEPTO: p.CONCEPTO,
              PREGUNTA: p.PREGUNTA,
              TIPO: p.TIPO,
              ORDEN: p.ORDEN,
              RESPUESTA: p.RESPUESTA || ""
            }));
          } else {
            return {
              ID: grupo.ID || null,
              ID_SECCIONES: seccion.ID,
              CONCEPTO: grupo.CONCEPTO,
              PREGUNTA: grupo.PREGUNTA,
              TIPO: grupo.TIPO,
              ORDEN: grupo.ORDEN,
              RESPUESTA: grupo.RESPUESTA || ""
            };
          }
        });
      });

      let post_data = {
        ID_PROYECTO: this.id,
        RESPUESTAS: respuestas_limpias,
        IMAGENES: this.imagenes
      };

      this.guardar_organigrama();
      this.insert_cargo();

      axios.post(GLOBAL_APISERVER + "/private/leconsultoria/proyecto/respuestas/", post_data)
        .then(response => {
          Swal.fire({
            title: "Guardado",
            text: "Se han guardado las respuestas",
            icon: "success",
            confirmButtonText: "Ok"
          }).then(result => {
            if (result.value) location.reload();
          });
        });
    },


    saveConstitutiveAct() {
      this.acta.FECHA = this.fecha;

      for (const brigada in this.acta) {
        if (Array.isArray(this.acta[brigada])) {
          this.acta[brigada] = JSON.stringify(this.acta[brigada]);
        }
      }
      let post_data = {
        ID_PROYECTO: this.id,
        ACTA: this.acta,
      };
      // console.log("Acta: ", this.acta);
      axios.put(GLOBAL_APISERVER + "/private/leconsultoria/actas/", post_data)
        .then(response => {
          // console.log("result: ",response);
          Swal.fire({
            title: 'Guardado',
            text: 'Se han guardado las respuestas',
            icon: 'success',
            confirmButtonText: 'Ok'
          }).then((result) => {
            if (result.value) {
              // console.log("result: ",result.value);
              location.reload();
            }
          }).catch(error => {
            console.error('Error en la solicitud:', error);
          });
        });
    },

    deleteBrigadista(index, brigada) {
      this.acta[brigada].splice(index, 1);
    },

    addBrigadista(brigada) {
      this.acta[brigada].push('');
    },

    obtener_datos_proyecto: function () {
      let th = this;
      let propiedadesBrigadistas = ['BRIGADISTAS_AUX', 'BRIGADISTAS_INCEN', 'BRIGADISTAS_EVAC', 'BRIGADISTAS_B_Y_R', 'BRIGADISTAS_MAT', 'BRIGADISTAS_MULTI'];
      axios.get(GLOBAL_APISERVER + "/private/leconsultoria/proyecto_le/?id=" + this.id).then(response => {
        this.proyecto = response.data.PROYECTO;
        if (response.data.ACTA) {
          this.acta = response.data.ACTA;
          this.id_acta = response.data.ACTA.ID;

          if (response.data.ACTIVOS) {
            this.activos = response.data.ACTIVOS;
          }

          for (let key in this.acta) {
            if (this.acta[key] == "1") {
              this.acta[key] = "";
            }
          }

          for (let propiedad of propiedadesBrigadistas) {
            if (this.acta[propiedad] == null || this.acta[propiedad] == "") {
              this.acta[propiedad] = [];
            }
            else {
              this.acta[propiedad] = JSON.parse(this.acta[propiedad]);
            }
          }

          this.fecha = this.acta.FECHA;
        }

        this.cliente = response.data.CLIENTE;
      });
    },

    obtener_organigrama: function () {
      let th = this;
      axios.get(GLOBAL_APISERVER + "/private/leconsultoria/organigrama/?id=" + this.id)
        // axios.get( GLOBAL_APISERVER + "/private/leconsultoria/organigrama/?id_proyecto=" + this.id_proyecto)
        .then(response => {
          th.organigrama = response.data.data;
          // console.log("balbalaba",  JSON.stringify(th.organigrama));
        });
    },
    cambiar_fecha: function () {
      this.dia = this.fecha.split("-")[2];
      var month = this.fecha.split("-")[1];
      var year = this.fecha.split("-")[0];
      //mes de numero a texto
      if (month == 1) {
        this.mes = "Enero";
      }
      if (month == 2) {
        this.mes = "Febrero";
      }
      if (month == 3) {
        this.mes = "Marzo";
      }
      if (month == 4) {
        this.mes = "Abril";
      }
      if (month == 5) {
        this.mes = "Mayo";
      }
      if (month == 6) {
        this.mes = "Junio";
      }
      if (month == 7) {
        this.mes = "Julio";
      }
      if (month == 8) {
        this.mes = "Agosto";
      }
      if (month == 9) {
        this.mes = "Septiembre";
      }
      if (month == 10) {
        this.mes = "Octubre";
      }
      if (month == 11) {
        this.mes = "Noviembre";
      }
      if (month == 12) {
        this.mes = "Diciembre";
      }
      this.year = year;
      // console.log("Fecha: ", this.fecha);
    }
  }

});
