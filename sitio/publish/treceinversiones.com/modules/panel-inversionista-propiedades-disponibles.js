axios.defaults.headers.common['token'] = global_token;

var saldoForm = new Vue({
    el: '#appVue',
    data: {
        proyectos: proyectos,
        inversionista: inversionista,
        //correoNotificacion: "isaacorozco598@gmail.com"
        filtro: ''
    },
    mounted: async function (){
        
    },
    methods: {
        obtenerTasa: function (index) {
            if(this.proyectos[index].TASA === "capital"){
                return this.proyectos[index].CAPITAL + "%";
            }else if(this.proyectos[index].TASA === "deuda"){
                return this.proyectos[index].DEUDA + "%";
            }else{
                return "";
            }
        },
        calcularInversion: function (index) {
            if((this.proyectos[index].TASA === "capital" || this.proyectos[index].TASA === "deuda") && this.proyectos[index].CANTIDAD_INVERTIR != ""){                
                if(this.proyectos[index].TASA === "capital"){
                    let cantidad_invertida = parseFloat(this.proyectos[index].CANTIDAD_INVERTIR);
                    let cantidad_invertidaStr = cantidad_invertida + "";
                    if(cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            cantidad_invertidaStr = "$ " + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(cantidad_invertidaStr.match(/\d+[.]\d/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d/g)[0].length){
                            cantidad_invertidaStr = "$ " + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(cantidad_invertidaStr.match(/\d+/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+/g)[0].length){
                            cantidad_invertidaStr = "$ " + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.proyectos[index].CANTIDAD_INVERTIRD = cantidad_invertidaStr;
                    let tasa_capital = parseFloat(this.proyectos[index].CAPITAL) / 100;
                    let ganancia = cantidad_invertida * tasa_capital;
                    let gananciaStr = ganancia + "";
                    if(gananciaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            gananciaStr = "$ " + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(gananciaStr.match(/\d+[.]\d/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d/g)[0].length){
                            gananciaStr = "$ " + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(gananciaStr.match(/\d+/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+/g)[0].length){
                            gananciaStr = "$ " + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.proyectos[index].GANANCIA = gananciaStr;
                    let total = cantidad_invertida + ganancia;
                    let totalStr = total + "";
                    if(totalStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            totalStr = "$ " + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(totalStr.match(/\d+[.]\d/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d/g)[0].length){
                            totalStr = "$ " + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(totalStr.match(/\d+/g) != null){
                        if(totalStr.length === totalStr.match(/\d+/g)[0].length){
                            totalStr = "$ " + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.proyectos[index].TOTALI = totalStr;
                    this.proyectos[index].MOSTRAR = true;
                }else if(this.proyectos[index].TASA === "deuda"){
                    let cantidad_invertida = parseFloat(this.proyectos[index].CANTIDAD_INVERTIR);
                    let cantidad_invertidaStr = cantidad_invertida + "";
                    if(cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(cantidad_invertidaStr.match(/\d+[.]\d/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(cantidad_invertidaStr.match(/\d+/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.proyectos[index].CANTIDAD_INVERTIRD = cantidad_invertidaStr;
                    let tasa_deuda = parseFloat(this.proyectos[index].DEUDA) / 100;
                    let ganancia = cantidad_invertida * tasa_deuda;
                    let gananciaStr = ganancia + "";
                    if(gananciaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(gananciaStr.match(/\d+[.]\d/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(gananciaStr.match(/\d+/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.proyectos[index].GANANCIA = gananciaStr;
                    let total = cantidad_invertida + ganancia;
                    let totalStr = total + "";
                    if(totalStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(totalStr.match(/\d+[.]\d/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(totalStr.match(/\d+/g) != null){
                        if(totalStr.length === totalStr.match(/\d+/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.proyectos[index].TOTALI = totalStr;
                    this.proyectos[index].MOSTRAR = true;
                }
            }else if(this.proyectos[index].CANTIDAD_INVERTIR === ""){
                this.proyectos[index].CANTIDAD_INVERTIRD = "";
                this.proyectos[index].GANANCIA = "";
                this.proyectos[index].TOTALI = "";
                this.proyectos[index].MOSTRAR = false;
            }
        },
        notificarInversion: async function (index){
            let nombre = this.inversionista.NOMBRE;
            nombre += this.inversionista.APELLIDOS != "" ? " " + this.inversionista.APELLIDOS : "";
            let response = await axios.post(`${global_apiserver}/public/crowfounding/notificacion/nuevo/?nombre=${nombre}&correo=${this.inversionista.EMAIL}&nombre_proyecto=${this.proyectos[index].NOMBRE}&cantidad_invertir=${this.proyectos[index].CANTIDAD_INVERTIRD}&tasa=${this.proyectos[index].TASA}&porcentaje=${[this.proyectos[index].CAPITAL, this.proyectos[index].DEUDA]}`);
            if(response.data.response === "success") {
                Swal.fire({
                    title: "¡Excelente!",
                    text: "En unos momentos el equipo de trece inversiones se comunicará contigo vía correo, para mandarte los contratos y los datos de la cuenta.",
                    icon: "success",
                    comfirmButtonText: "Ok"
                });
            }else if(response.data.response === "error"){
                Swal.fire({
                    title: "¡Algo salió mal!",
                    text: "No se pudo enviar tu solicitud, por favor vuelve a intentar.",
                    icon: "error",
                    comfirmButtonText: "Ok"
                });
            }
        },
        filtrar_proyectos: function(filtro){
            console.log("Prueba");
            location.href =`./panel-inversionista-propiedades-disponibles?filtro=${this.filtro}`;
        }
    }
})