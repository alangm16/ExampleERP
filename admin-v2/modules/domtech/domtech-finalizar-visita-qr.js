axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        link_qr: "",
        restringir: false,
        debounceTimer: null,
    },
    mounted: async function () {
        let th = this;
        this.autofocusFunc();
        /* $('#inputLinkQR').keypress(function(event){
            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){
                th.elegirVisita();
            }
        }); */
    },
    methods: {
        /* elegirVisita: async function(){
            
        } */
        checkFolio: async function () {
            let arrSplitSlash = this.link_qr.split("/");
            let arrSplitDash = this.link_qr.split("-");

            let combinedArray = arrSplitSlash.concat(arrSplitDash);

            let arrSplit = [...new Set(combinedArray)];

            this.link_qr = arrSplit[arrSplit.length - 1];

            this.link_qr.trim();

            if (this.link_qr.length >= 1) {
                if (/^[A-Za-z0-9]+$/.test(this.link_qr) && arrSplit.length === 1) {
                    const getVisitaByQR = await axios.get(`${GLOBAL_APISERVER}/private/domtech/get_visita_by_qr/?folio=${this.link_qr}`);

                    if (getVisitaByQR.data.response === "success") {
                        if (this.restringir) {
                            const post_data = {
                                STATUS: 'FINALIZADA',
                                HASH: this.link_qr,
                                FECHA_SALIDA: moment().format('yyyy-MM-DD HH:mm:ss'),
                            };

                            const postRestringirVisita = await axios.post(`${GLOBAL_APISERVER}/private/domtech/restringir_visita_by_qr/`, post_data);

                            if (postRestringirVisita.data.response === 'success') {
                                toastr.success("El visitante se ha restringido", 'VISITANTE RESTRINGIDO');
                                this.link_qr = "";
                                this.restringir = false;
                            } else {
                                toastr.warning("Algo salió mal", 'ADVERTENCIA');
                                this.link_qr = "";
                                this.restringir = false;
                            }
                        } else {
                            const put_data = {
                                STATUS: 'FINALIZADA',
                                FECHA_SALIDA: moment().format('yyyy-MM-DD HH:mm:ss'),
                                FOLIO: this.link_qr,
                            };
                            const putFinalizarVisitaQR = await axios.post(`${GLOBAL_APISERVER}/private/domtech/upd_visita_by_qr/`, put_data, {
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                            });

                            if (putFinalizarVisitaQR.data.response === 'success') {
                                Swal.fire("Visita Finalizada", "La visita ha sido finalizada exitosamente", "success");
                                this.link_qr = "";
                                this.restringir = false;
                            } else if (putFinalizarVisitaQR.data.response === 'warning') {
                                toastr.warning(putFinalizarVisitaQR.data.message, 'ADVERTENCIA', {
                                    timeOut: 2000,
                                    positionClass: 'toast-top-center',
                                    tapToDismiss: false,
                                    width: '1000px',

                                });
                                this.link_qr = "";
                                this.restringir = false;
                            }
                        }
                    } else if (getVisitaByQR.data.response === "warning") {
                        Swal.fire("Algo salió mal", "No existe la visita o esta finalizada", "error");
                        this.link_qr = "";
                    }
                } else if (/^[A-Za-z0-9]+$/.test(this.link_qr) && arrSplit.length == 1 && this.link_qr != "") {
                    toastr.warning("El link no es válido", 'ADVERTENCIA');
                    this.link_qr = "";
                }
            }
        },
        autofocusFunc: function () {
            $("#inputLinkQR").focus();
        },
        delay(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        },
        filtrarEntrada(event) {
            // Filtrar caracteres no numéricos
            this.link_qr = event.target.value.replace(/\D/g, '');
          }
    }
});