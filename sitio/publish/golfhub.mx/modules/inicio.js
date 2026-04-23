axios.defaults.headers.common['token'] = global_token; // for all requests
Vue.component("modal", {
  template: "#modal-template"
});

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hellouw there!',
        busqueda: '',
        showModal: false,
        showPopup: true,
        mensajeHorarioEspecial: null,
        horariosEsp_DB: [],
        fechas_DB: [],
        fechasNoLabHrsEsp: [],
        fechasYhorasHrsEsp: [],
        horariosEspecialesVisual: []
    },
    mounted: async function(){
        this.init(); //init will execute at pageload
        await this.obtenerHorariosEspeciales();

        if(window.login_golfhub != "not password") {
          this.showPopup = true;
          await this.mostrarAlertaYModal();
        }

        // this.showPopup = false;

    },
    methods:{
        init:function(){
            console.log("INICIO");   
            console.log(this.showModal)     
        },
        async mostrarAlertaYModal() {
            await this.mostrarFechaProxima();
        },
        closePopup() {
            this.showPopup = false;
            this.showModal = true;
        },
        enviar_mensaje: function(){            
            var params = "?";

            if ($("#txtNombre").val() == "") { return; }
            if ($("#txtEmail").val() == "") { return; }
            if ($("#txtSubject").val() == "") { return; }
            if ($("#txtMessage").val() == "") { return; }

            params = params + "nombre=" + $("#txtNombre").val();
            params = params + "&apellidos=";
            params = params + "&celular=";
            params = params + "&correo=" + $("#txtEmail").val();          
            params = params + "&mensaje=" + "Asunto: " + $("#txtSubject").val() +  "<br/>Mensaje: " + $("#txtMessage").val();
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response.data.message);
                  console.log(response.data);                 
                  console.log(response);
                  console.log(params);
                  if (response.data.response == "ok"){
                        Swal.fire({
                          title: '¡Muy bien!',
                          text: 'Se ha enviado tu mensaje',
                          icon: 'success',
                          confirmButtonText: 'Continuar'
                        }).then((result) => {
                          if (result.isConfirmed) {
                            document.location.reload(true);
                          }
                        });
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
        },
        async obtenerHorariosEspeciales(){
            const respHorariosEsp = await axios.get(global_apiserver + "/public/golfhub/horarios-especiales/");
            let horarios_especiales = respHorariosEsp.data.data;
            this.horariosEsp_DB = horarios_especiales
            
            let fechas = [];
            for (const i in horarios_especiales) {
                const diaLaboral = horarios_especiales[i].DIA_HABIL;
                const fechaApertura = moment(horarios_especiales[i].FECHA_INICIO).format('YYYY-MM-DD');
                const fechaCierre = moment(horarios_especiales[i].FECHA_FIN).format('YYYY-MM-DD');
                const horaApertura= horarios_especiales[i].HORA_INICIAL;
                const horaCierre= horarios_especiales[i].HORA_FINAL;
                const descripcion = horarios_especiales[i].DESCRIPCION;
                const mensaje = horarios_especiales[i].MENSAJE;
                fechas.push(
                    [diaLaboral, fechaApertura, fechaCierre,horaApertura, horaCierre,descripcion, mensaje]
                )
            }
            console.log(fechas);
            this.fechas_DB = fechas;
            this.obtenerFechasHorEsp();
        },
        async mostrarFechaProxima() {
            try {
              if (this.horariosEsp_DB && this.horariosEsp_DB.length > 0) {
                const hoy = moment();
                const unaSemanaDespues = moment().add(7, 'days');
          
                const horariosEnRango = this.horariosEsp_DB.filter(horario => {
                  const fechaInicio = moment(horario.FECHA_INICIO);
                  const fechaFin = moment(horario.FECHA_FIN);
                  return (fechaInicio.isSameOrAfter(hoy, 'day') && fechaInicio.isSameOrBefore(unaSemanaDespues, 'day')) ||
                         (fechaFin.isSameOrAfter(hoy, 'day') && fechaFin.isSameOrBefore(unaSemanaDespues, 'day')) ||
                         (fechaInicio.isSameOrBefore(hoy, 'day') && fechaFin.isSameOrAfter(hoy, 'day'));
                });
          
                if (horariosEnRango.length > 0) {
                  horariosEnRango.sort((a, b) => moment(a.FECHA_INICIO).diff(moment(b.FECHA_INICIO)));
                  const horarioProximo = horariosEnRango[0];
          
                  // Obtener el mensaje del arreglo fechas_DB
                  const fechaEncontrada = this.fechas_DB.find(fecha => 
                    fecha[1] === moment(horarioProximo.FECHA_INICIO).format('YYYY-MM-DD')
                  );
          
                  if (fechaEncontrada) {
                    // El mensaje está en la posición 6 del arreglo
                    this.mensajeHorarioEspecial = fechaEncontrada[6];
                    this.showPopup = true;
                  } else {
                    // Si no se encontró un horario especial dentro del rango de 7 días, mostrar directamente el modal
                    this.showModal = true;
                    this.showPopup = false;
                  }
                } else {
                  // Si no se encontró ningún horario especial dentro del rango de 7 días, mostrar directamente el modal
                  this.showModal = true;
                  this.showPopup = false;
                }
              }
            } catch (error) {
              console.error('Error mostrando el horario especial próximo:', error);
            }
        },

        obtenerFechasHorEsp(){
            let fechasNoLaborales = []
            let fechas_horarios = []
            const fechasDB = this.fechas_DB
            const horEspDB = this.horariosEsp_DB
        
            for (const horEspDBKey in horEspDB) {
                if (horEspDB[horEspDBKey].DIA_HABIL === '1') {
                    if (horEspDB[horEspDBKey].FECHA_INICIO !== horEspDB[horEspDBKey].FECHA_FIN) {
                        let minFecha = horEspDB[horEspDBKey].FECHA_INICIO.split('-')
                        let maxFecha = horEspDB[horEspDBKey].FECHA_FIN.split('-')
                        fechas_horarios.push([minFecha.join('-'), horEspDB[horEspDBKey].HORA_INICIAL, horEspDB[horEspDBKey].HORA_FINAL])
                        if (minFecha[2] !== maxFecha[2]) {
                            minFecha[2] = (parseInt(minFecha[2]) + 1).toString()
                            fechas_horarios.push([minFecha.join('-'), horEspDB[horEspDBKey].HORA_INICIAL, horEspDB[horEspDBKey].HORA_FINAL])
                        }
                    } else {
                        fechas_horarios.push([horEspDB[horEspDBKey].FECHA_INICIO, horEspDB[horEspDBKey].HORA_INICIAL, horEspDB[horEspDBKey].HORA_FINAL])
                    }
                }
            }
        
            for (const fechasDBKey in fechasDB) {
                if (fechasDB[fechasDBKey][0] === '0') {
                    if (fechasDB[fechasDBKey][1] !== fechasDB[fechasDBKey][2]) {
                        let minFecha = fechasDB[fechasDBKey][1].split('-')
                        let maxFecha = fechasDB[fechasDBKey][2].split('-')
        
                        for (let i = parseInt(minFecha[2]); i < (parseInt(maxFecha[2]) + 1); i++) {
                            minFecha[2] = (i.toString().padStart(2, '0'))
                            fechasNoLaborales.push(minFecha.join('-'))
                        }
                    } else {
                        fechasNoLaborales.push(fechasDB[fechasDBKey][1])
                    }
                }
            }
        
            this.fechasNoLabHrsEsp = fechasNoLaborales
            this.fechasYhorasHrsEsp = fechas_horarios
        
            // Nueva variable para visualizar los horarios especiales
            this.horariosEspecialesVisual = this.fechasYhorasHrsEsp.map(horario => {
                return `Fecha: ${horario[0]}, Hora Inicial: ${horario[1]}, Hora Final: ${horario[2]}`;
            });
        
            //console.log(this.horariosEspecialesVisual); // Aquí puedes visualizar los horarios formateados
        },
    },
})