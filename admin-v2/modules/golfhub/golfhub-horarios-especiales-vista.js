axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        fecha_inicial: null,
        fecha_final: null
    },
    mounted: function () {
             },
    methods: {
        buscar: async function () {
            if (this.validarFechas()) {
                app.getHorarios();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Fechas erroneas",
                    text: "Ha ingresado fechas erroneas",
                });
            }
        },
        validarFechas: function () {

            if ((this.fecha_inicial < this.fecha_final) || this.fecha_inicial === null || this.fecha_final === null || this.fecha_inicial === "" || this.fecha_final === "")
                return true;

            return false;
        }
    },
});

var app = new Vue({
    el: '#vue-content',
    data: {
        horarios_especiales: [],
        horasApertura: [
            '06:00:00',
            '07:00:00',
            '08:00:00',
            '09:00:00',
            '10:00:00',
            '11:00:00',
            '12:00:00',
            '13:00:00',
            '14:00:00'
        ],
        horasCierre: [
            '15:00:00',
            '16:00:00',
            '17:00:00',
            '18:00:00',
            '19:00:00',
            '20:00:00',
            '21:00:00'
        ],
        horario_editar: {},
        hoy: '',
        fechas_bloqueadas: [],
        rango: [],
        errorDescripcion: false
    },
    mounted: function () {

        this.getHorarios();

    },
    methods: {
        formatearHora: function(horaString) {
            let [horas, minutos] = horaString.split(':');
            return `${horas}:${minutos}`;
        },
        getHorarios: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/golfhub/horarios/especiales/?fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}`);
        
                console.log("Datos recibidos del servidor:", response.data);
        
                this.horarios_especiales = response.data;
        
                this.horarios_especiales = this.horarios_especiales.map((horario) => {
                    return {
                        ...horario,
                        DIA_HABIL_BLN: horario.DIA_HABIL == "1" ? true : false,
                        DIAS_SEMANA: this.obtenerRangoDiasSemana(horario.FECHA_INICIO, horario.FECHA_FIN),
                        MENSAJE: horario.MENSAJE || '' // Aseguramos que MENSAJE siempre tenga un valor
                    }
                });
        
                console.log("Horarios especiales procesados:", this.horarios_especiales);
            } catch (error) {
                console.error("Error al obtener horarios:", error);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No se pudieron cargar los horarios especiales"
                });
            }
        },
        showModal: function (id) {
            this.horario_editar = {};
        
            this.horarios_especiales.map((horario) => {
                if (horario.ID == id) {
                    // Asegúrate de incluir todos los campos necesarios
                    this.horario_editar = {
                        ID: horario.ID,
                        DESCRIPCION: horario.DESCRIPCION || '',
                        MENSAJE: horario.MENSAJE || '',
                        FECHA_INICIO: horario.FECHA_INICIO,
                        FECHA_FIN: horario.FECHA_FIN,
                        HORA_INICIAL: horario.HORA_INICIAL,
                        HORA_FINAL: horario.HORA_FINAL,
                        DIA_HABIL: horario.DIA_HABIL,
                        DIA_HABIL_BLN: horario.DIA_HABIL == "1" ? true : false,
                        ULTIMA_HORA: horario.ULTIMA_HORA
                    };
                    console.log("Horario cargado para editar:", this.horario_editar);
                }
            });
        
            this.bloquearFechas();
            this.obtenerRango();
            this.limpiarBloqueadas();
        
            $('#modal-editar-horario-especial').modal('show');
        },
        deleteHorario: async function (id) {


            const response = await axios.delete(GLOBAL_APISERVER + `/private/golfhub/horarios/especiales/?id=${id}`);

            if (!(response.data[0])) {
                Swal.fire({
                    icon: "error",
                    title: "Ha ocurrido un error",
                    text: "Los cambios no fueron guardados",
                });
            }

            Swal.fire("¡Completado!", response.data.message , "success");

             
            this.getHorarios();
            this.fechas_bloqueadas = [];

        },
        updateHorario: async function (id) {
            // Comprobar si la descripción está vacía
            if (!this.horario_editar.DESCRIPCION || !this.horario_editar.DESCRIPCION.trim()) {
              Swal.fire({
                icon: "warning",
                title: "Descripción requerida",
                text: "Por favor, ingresa una descripción antes de guardar.",
              });
              return;
            }
            
            // Generar mensaje sugerido con los datos actuales
            const mensajeSugerido = this.formatearMensaje(
                this.horario_editar.FECHA_INICIO,
                this.horario_editar.HORA_INICIAL,
                this.horario_editar.HORA_FINAL
            );

            // Comparar mensaje actual con el generado
            const mensajeActual = this.horario_editar.MENSAJE?.trim() || "";
            const mensajeGenerado = mensajeSugerido.trim();

            // Actualizar el mensaje con la nueva descripción y el horario
            if (mensajeActual === mensajeGenerado || mensajeActual === "") {
                this.horario_editar.MENSAJE = mensajeSugerido;
              } else {
            }
          
            if (!this.horario_editar.MENSAJE || !this.horario_editar.MENSAJE.trim()) {
              Swal.fire({
                icon: "warning",
                title: "Mensaje requerido",
                text: "Por favor, ingresa un mensaje antes de guardar.",
              });
              return;
            }
          
            $('#modal-editar-horario-especial').modal('hide');
            this.parsearEntradas();
            this.obtenerRango();
          
            // Agregamos un log para ver qué datos se están enviando
            console.log("Datos a enviar:", {
              id: id,
              horario: this.horario_editar
            });
          
            if (this.validarEntradas()) {
              if (!this.validarFechas()) {
                try {
                  // Asegúrate de que todos los campos necesarios estén incluidos
                  const datosAEnviar = {
                    ID: id,
                    DESCRIPCION: this.horario_editar.DESCRIPCION,
                    MENSAJE: this.horario_editar.MENSAJE,
                    FECHA_INICIO: this.horario_editar.FECHA_INICIO,
                    FECHA_FIN: this.horario_editar.FECHA_FIN,
                    HORA_INICIAL: this.horario_editar.HORA_INICIAL,
                    HORA_FINAL: this.horario_editar.HORA_FINAL,
                    DIA_HABIL: this.horario_editar.DIA_HABIL,
                    ULTIMA_HORA: this.horario_editar.ULTIMA_HORA
                  };
          
                  console.log("Datos formateados para enviar:", datosAEnviar);
          
                  let response = await axios.put(
                    GLOBAL_APISERVER + `/private/golfhub/horarios/especiales/?id=${id}`, 
                    datosAEnviar
                  );
          
                  console.log("Respuesta del servidor:", response.data);
          
                  if (response.data.response == "success") {
                    if(this.validarEntradas().band){
                      Swal.fire(this.validarEntradas().message);
                    } else {
                      Swal.fire("¡Completado!", "", "success");
                    }
                    $("#modal-editar-horario-especial").modal("hide");
          
                    await this.getHorarios(); // Agregamos await aquí
          
                    this.horario_editar = {};
          
                    return;
                  } else {
                    throw new Error("La respuesta no fue exitosa");
                  }
                } catch (error) {
                  console.error("Error al actualizar:", error);
                  Swal.fire({
                    icon: "error",
                    title: "Ha ocurrido un error",
                    text: "Los cambios no fueron guardados. Detalles: " + error.message,
                  });
                }
              }
            }
        },
        formatearMensaje(fechaInicio, horaInicial, horaFinal) {
            const diaDelaSemana = this.obtenerDiaSemana(fechaInicio);
            const dia = this.obtenerDia(fechaInicio);
            const mes = this.obtenerMes(fechaInicio);
            const descripcion = this.horario_editar.DESCRIPCION.trim();
            return `El próximo ${diaDelaSemana} ${dia} de ${mes} por ${descripcion} tendremos un horario de ${horaInicial} a ${horaFinal}`;
        },
        obtenerDia(fechaString) {
            const fecha = moment(fechaString);
            console.log(fecha);
            return fecha.date();
        },
        obtenerMes(fechaString) {
            moment.locale("es");
            const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            const fecha = moment(fechaString);
            return fecha.format("MMMM");
        },  
        obtenerDiaSemana(fechaString) {
            moment.locale("es");
            const diasSemana = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
            const fecha = moment(fechaString);
            return fecha.format("dddd");
        },
        showWarning: function (id) {
            Swal.fire({
                title: "¿Esta seguro de eliminar este elemento?",
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                denyButtonText: `Cancelar`
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteHorario(id);
                } else if (result.isDenied) {
                    Swal.fire("Los cambios no fueron guardados", "", "info");
                }
            });
        },
        bloquearFechas: function () {

            this.horarios_especiales.forEach((horario) => {

                let fecha_inicio = horario.FECHA_INICIO;
                let fecha_fin = horario.FECHA_FIN;

                if (fecha_inicio != fecha_fin) {

                    let fecha = new Date(fecha_inicio);

                    var fecha1 = moment(fecha_inicio);
                    var fecha2 = moment(fecha_fin);

                    var diasDif = fecha2.diff(fecha1, 'days');


                    for (let i = 0; i < diasDif; i++) {

                        fecha.setDate(fecha.getDate() + 1);
                        let dia = String(fecha.getDate()).padStart(2, '0');
                        let mes = String(fecha.getMonth() + 1).padStart(2, '0');
                        let anio = fecha.getFullYear();

                        this.fechas_bloqueadas.push(`${anio}-${mes}-${dia}`);
                    }

                    this.fechas_bloqueadas.push(fecha_fin);


                } else {

                    this.fechas_bloqueadas.push(fecha_inicio);
                }


            })

             
        },
        parsearEntradas: function () {
            // Mantener los datos existentes
            this.horario_editar = {
                ...this.horario_editar,
                ULTIMA_HORA: this.agregarUnaHora(this.horario_editar.HORA_FINAL),
                // Asegúrate de que el MENSAJE se mantenga
                MENSAJE: this.horario_editar.MENSAJE || ''
            };
        
            // parseos según el dia laboral 
            this.horario_editar.DIA_HABIL = this.horario_editar.DIA_HABIL_BLN == true ? "1" : "0";
            this.horario_editar.DIA_HABIL_STR = this.horario_editar.DIA_HABIL_BLN == true ? "Si" : "No";
        
            console.log("Datos después de parsear:", this.horario_editar);
        
            if (!this.horario_editar.DIA_HABIL_BLN) {
                this.horario_editar.HORA_INICIAL = "00:00:00";
                this.horario_editar.HORA_FINAL = "00:00:00";
                this.horario_editar.ULTIMA_HORA = "00:00:00";
            }
        },
        validarEntradas: function () {
            // Validar que el mensaje no esté vacío
            if (!this.horario_editar.MENSAJE || !this.horario_editar.MENSAJE.trim()) {
                Swal.fire({
                    icon: "error",
                    title: "Datos incorrectos",
                    text: "El mensaje no puede estar vacío",
                });
                return false;
            }
        
            if((this.horario_editar.HORA_INICIAL != "00:00:00" && this.horario_editar.HORA_FINAL != "00:00:00") || this.horario_editar.DIA_HABIL_BLN == false){
                if (this.horario_editar.FECHA_INICIO != "" && this.horario_editar.FECHA_FIN != "") {
                    if (this.horario_editar.FECHA_INICIO <= this.horario_editar.FECHA_FIN) {
                        if(this.horario_editar.DIA_HABIL_BLN == false){
                            return {
                                message: {
                                    icon: "warning",
                                    title: "Se ha seleccionado día inhabil",
                                    text: "Las horas no se guardan cuando es día inhabil, por default ambas son 00:00:00",
                                },
                                band: true
                            }
                        }
                        return true;
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Datos incorrectos",
                            text: "Las fechas son incorrectos",
                        });
                    }
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Datos incorrectos",
                        text: "Fechas no ingresadas",
                    });
                }
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Datos incorrectos",
                    text: "Las horas no coinciden con el dia laboral",
                });
            }
        },
        obtenerRango: function () {

            let rang = [];
            let fecha_inicio = this.horario_editar.FECHA_INICIO;
            let fecha_fin = this.horario_editar.FECHA_FIN;

             
            if (fecha_inicio != fecha_fin) {

                let fecha = new Date(fecha_inicio);

                var fecha1 = moment(fecha_inicio);
                var fecha2 = moment(fecha_fin);

                var diasDif = fecha2.diff(fecha1, 'days');


                for (let i = 0; i < diasDif; i++) {

                    fecha.setDate(fecha.getDate() + 1);
                    let dia = String(fecha.getDate()).padStart(2, '0');
                    let mes = String(fecha.getMonth() + 1).padStart(2, '0');
                    let anio = fecha.getFullYear();

                     
                    rang.push(`${anio}-${mes}-${dia}`);
                }

                                 rang.push(fecha_fin);


            } else {
                rang.push(fecha_inicio);
            }

            this.rango = rang;
        },
        validarFechas: function () {

            const bandera = this.rango.some((fecha_nueva) =>
                this.fechas_bloqueadas.includes(fecha_nueva)
            );

                          
             

             
            if (bandera) {
                Swal.fire({
                    icon: "error",
                    title: "Ha ocurrido un error",
                    text: "Las fechas seleccionadas ya estan registradas",
                });
            }

            return bandera;
        },
        limpiarBloqueadas: function () {

            this.rango.forEach((fecha_editar) => {
                this.fechas_bloqueadas = this.fechas_bloqueadas.filter((fecha_bloqueada) => fecha_bloqueada !== fecha_editar);
            });

        },
        agregarUnaHora: function (horaString) {

            let [horas, minutos, segundos] = horaString.split(':').map(Number);
            

            let fecha = new Date();
            fecha.setHours(horas, minutos, segundos);
            
  
            fecha.setHours(fecha.getHours() + 1);
            
            let horasNuevas = String(fecha.getHours()).padStart(2, '0');
            let minutosNuevos = String(fecha.getMinutes()).padStart(2, '0');
            let segundosNuevos = String(fecha.getSeconds()).padStart(2, '0');
            
            return `${horasNuevas}:${minutosNuevos}:${segundosNuevos}`;
        },
        obtenerRangoDiasSemana: function (fecha_inicio, fecha_fin){

            let rango_dias = [];

            if (fecha_inicio != fecha_fin) {

                let fecha = new Date(fecha_inicio);

                var fecha1 = moment(fecha_inicio);
                var fecha2 = moment(fecha_fin);

                var diasDif = fecha2.diff(fecha1, 'days');


                for (let i = 0; i < diasDif; i++) {

                    fecha.setDate(fecha.getDate() + 1);
                    let dia = String(fecha.getDate()).padStart(2, '0');
                    let mes = String(fecha.getMonth() + 1).padStart(2, '0');
                    let anio = fecha.getFullYear();

                     
                    rango_dias.push(`${anio}-${mes}-${dia}`);
                }

                                 rango_dias.push(fecha_fin);


            } else {
                rango_dias.push(fecha_inicio);
            }

            diasSemana =["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];

            let diasSemanaHorario = []

            

            rango_dias.forEach((dia) => {
                date = new Date(dia)
                diaSemana = date.getUTCDay()
                console.log(diaSemana)
                diasSemanaHorario.push(diasSemana[diaSemana]);
            })

            return diasSemanaHorario;


        }
    }
})