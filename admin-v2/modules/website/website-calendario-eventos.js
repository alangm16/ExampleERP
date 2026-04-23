axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        calendario: null,
        eventosInsert: [],
        eventosUpdate: [],
        eventosDelete: [],
        lastID: -1,
        eventoModal: {},
        guardarOp: ""
    },
    mounted: async function() { // init

        jQuery(document).ready(function() {
            app.calendarioInit();
            
        });

        this.limpiarModal();

    },
    methods: {
        calendarioInit: function() {
    
            var calendarEl = document.getElementById('kt_calendar');
            app.calendario = new FullCalendar.Calendar(calendarEl, {
                themeSystem: 'bootstrap',

                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },

                locale: 'es',
                nowIndicator: true,
                initialView: 'dayGridMonth',
                now: new Date(Date.now()),
                editable: true,
                dayMaxEventRows: 3,
                navLinks: true,
                //recupera los eventos desde la BD y los cambios locales
                events: async function(info, successCallback, failureCallback) {

                    let start = info.start.toISOString().slice(0, 19).replace('T', ' ');
                    let end = info.end.toISOString().slice(0, 19).replace('T', ' ');
                    //console.log(`${start}-${end}`);
                    eventosDB = await app.getEventosRango(start, end);
                    //console.log(eventosDB);
                    if(eventosDB) {
                        let eventosFiltrados = [];
                        //descarta los elementos de los cuales ya se hicieron cambios locales
                        eventosDB.forEach(elementDB => {
                            let indiceModificados = app.eventosUpdate.findIndex(element => {return element.id == elementDB.ID });
                            let indiceBorrados = app.eventosDelete.findIndex(element => {return element.id == elementDB.ID });
                            //si NO fue borrado ni modificado localmente
                            if( !(indiceModificados > -1 || indiceBorrados > -1)  ) {
                                eventosFiltrados.push(elementDB);
                            }
                        });
                        let eventosAll = eventosFiltrados.map(element => {

                            let inicio = app.convierteZonaHoraria(`${element.FECHA_INICIO}Z`);
                            //si fin es nulo, la duración por defecto es una hora
                            let fin = element.FECHA_FIN ? app.convierteZonaHoraria(`${element.FECHA_FIN}Z`) : moment(inicio).add(1, 'h').toDate();
                            let todoElDia = fin-inicio >= 24 * 3600 * 1000 ? true : false;

                            if(app.lastID < element.ID) app.lastID = element.ID;
                            return {
                                id: element.ID,
                                title: element.TITULO,
                                //description: element.TITULO,
                                start: inicio,
                                end: fin,
                                //className: "fc-event-primary"
                                className: "fc-event-light fc-event-solid-primary",
                                allDay: todoElDia,
                                startEditable: true,
                                durationEditable: true
                            }
                        });
                        successCallback(eventosAll.concat(app.eventosInsert).concat(app.eventosUpdate));
                    }
                    else failureCallback();
                },

                eventClick: function(info) {
                    //console.log(info);
                    app.showModalEvento("editar", info.event);
                },
                //llamado al modificar un evento, ya sea arrastrando y soltando, o al guardar desde el modal
                eventChange: function(changeInfo) {
                    //console.log(changeInfo.event)
                    let eventoID = changeInfo.event.id;

                    let indiceModificados = app.eventosUpdate.findIndex(element => {return element.id == eventoID });
                    let indiceInsertados = app.eventosInsert.findIndex(element => {return element.id == eventoID });
                    //si el elemento se encuentra en insertados o modificados, actualiza esos objetos
                    if(indiceModificados > -1) {
                        app.eventosUpdate[indiceModificados] = changeInfo.event;
                    } else if(indiceInsertados > -1) {
                        app.eventosInsert[indiceInsertados] = changeInfo.event;
                    //si no, agrega el elemento a los modificados
                    } else {
                        app.eventosUpdate.push(changeInfo.event);
                    }
                    
                }
    
            });
    
            app.calendario.render();
        },

        getEventosRango: async function(start,end) {
            const response = await axios.get(GLOBAL_APISERVER + `/private/calendario/eventos/no_borrados/rango/?start=${start}&end=${end}`);
            if(response.data.response === "success")
                return response.data.data;
            else return [];
        },

        showModalEvento(op, evento = null){
            this.guardarOp = op;
            if (op == "insertar") {
                $("#modal-evento-label").html("Agregar evento");
                this.limpiarModal();
            }
            else if (op == "editar") {
                $("#modal-evento-label").html("Editar evento");
                this.eventoModal.ID = evento.id;
                this.eventoModal.TITULO = evento.title;

                let inicio = moment(evento.start).format().slice(0,19);
                let fin = moment(evento.end).format().slice(0,19);
                
                this.eventoModal.FECHA_INICIO = inicio;
                this.eventoModal.FECHA_FIN = fin;
            }
            $("#modal-evento").modal("show");
        },

        guardarEvento() {
            let eventoID = this.eventoModal.ID;
            let inicio = new Date(this.eventoModal.FECHA_INICIO);
            let fin = new Date(this.eventoModal.FECHA_FIN);

            if (fin-inicio < 0) {
                alert("La fecha de inicio no puede ser mayor que la fecha de fin. Por favor, vuelva a intentarlo.");
                return;
            }

            let todoElDia = fin-inicio >= 24 * 3600 * 1000 ? true : false;
            
            if(this.guardarOp == "insertar") {
                this.lastID++; 

                let newEvento = {
                    id: this.lastID,
                    title: this.eventoModal.TITULO,
                    start: inicio,
                    end: fin,
                    className: "fc-event-light fc-event-solid-primary",
                    allDay: todoElDia,
                    startEditable: true,
                    durationEditable: true
                };
                this.eventosInsert.push(newEvento);
                this.calendario.refetchEvents();
            }
            else if(this.guardarOp == "editar") {
                //console.log(`editaré: ${eventoID}`);
                this.calendario.getEventById(eventoID).setDates(inicio, fin, {allDay: todoElDia});
                this.calendario.getEventById(eventoID).setProp("title", this.eventoModal.TITULO);
            }
            $("#modal-evento").modal("hide");
        },

        borrarEvento() {
            let eventoID = this.eventoModal.ID;

            let indiceInsertados = this.eventosInsert.findIndex(element => {return element.id == eventoID });
            let indiceModificados = this.eventosUpdate.findIndex(element => {return element.id == eventoID });
            //borra del arreglo de insertados (si está)
            if (indiceInsertados > -1) {
                this.eventosInsert.splice(indiceInsertados,1);
            } else {
                //borra del arreglo de modificados (si está), y agrégalo al arreglo de borrados
                if (indiceModificados > -1) {
                    this.eventosUpdate.splice(indiceModificados,1);
                }
                this.eventosDelete.push(this.calendario.getEventById(eventoID));
            }
            this.calendario.getEventById(eventoID).remove();
            $("#modal-evento").modal("hide");
        },

        async guardarCambios() {
            let insertErr = false, updateErr = false, deleteErr = false;
            //INSERCIONES
            for(evento of this.eventosInsert) {
                console.log(evento);

                let postData = {
                    TITULO: evento.title,
                    FECHA_INICIO: evento.start.toISOString().slice(0, 19).replace('T', ' '),
                    FECHA_FIN: evento.end.toISOString().slice(0, 19).replace('T', ' ')
                }
                console.log(postData);
                await axios.post(GLOBAL_APISERVER + '/private/calendario/evento/', postData
                    ).then(function(response) {
                        if (response.data.response == "success") {
                            console.log("Nuevo evento insertado con éxito");
                        }
                        else{
                            toastr.error(response.data.message);
                            insertErr = true;
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                        insertErr = true;
                    });
            }
            //ACTUALIZACIONES
            for(evento of this.eventosUpdate) {

                let putData = {
                    ID: evento.id,
                    TITULO: evento.title,
                    FECHA_INICIO: evento.start.toISOString().slice(0, 19).replace('T', ' '),
                    FECHA_FIN: evento.end.toISOString().slice(0, 19).replace('T', ' ')
                }
                await axios.put(GLOBAL_APISERVER + '/private/calendario/evento/', putData
                    ).then(function(response) {
                        if (response.data.response == "success") {
                            console.log(`Evento con id ${evento.id} actualizado con éxito`);
                        }
                        else{
                            toastr.error(response.data.message);
                            updateErr = true;
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                        updateErr = true;
                    });
            }
            //BORRADOS
            for(evento of this.eventosDelete) {
                let putData = {
                    ID: evento.id,
                    ARCHIVADO: 1
                }
                await axios.put(GLOBAL_APISERVER + '/private/calendario/evento/eliminar/', putData
                    ).then(function(response) {
                        if (response.data.response == "success") {
                            console.log(`Evento con id ${evento.id} borrado con éxito`);
                        }
                        else{
                            toastr.error(response.data.message);
                            deleteErr = true;
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                        deleteErr = true;
                    });
            }
            if(insertErr || updateErr || deleteErr) {
                Swal.fire("¡Algo salió mal!", "", "error");
                return;
            }
            Swal.fire("¡Excelente!", "Los cambios han sido guardados", "success")
            .then(result => {
                location.reload();
            });
            
        },

        limpiarModal() {
            let inicio = moment().format().slice(0,19);
            let fin = moment().add(60, 'm').format().slice(0,19);
            this.eventoModal = {
                ID: -1,
                TITULO: "",
                FECHA_INICIO: inicio,
                FECHA_FIN: fin
            }
        },

        //recibe string en UTC, devuelve la fecha en la zona horaria actual
        convierteZonaHoraria(fechaStr) {
            const zona = Intl.DateTimeFormat().resolvedOptions().timeZone;
            return new Date(new Date(fechaStr).toLocaleString("en-US", {timeZone: zona}));
        }
        
    }
});