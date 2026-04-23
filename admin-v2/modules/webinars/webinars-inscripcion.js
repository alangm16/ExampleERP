axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content', 
    data: {
        descuento:null,
        response_cupon: {},
        cupon: {},
        ubicacion : 1,
        curso: [],
        datos:false,
        webinar: null,
        fechas: [],
        fecha:null,
        usuario: {},
        pago:"",
        precio: [],
        efectivo:"",
        paga_con:null,
        cambio: null,
        costo:"",
        folio:"",
        banco:"",
        cuenta:"",
        nom_web:"",
        referencia:"",
        tipo:"",
        tipo_pago:"",
        date:null,
        hora:null,
        id_curso:null,
        modalidad_asistencia: '',
        modalidad_seleccionada: '',
        validacion_usuario: false,
        es_congreso: false,
        val_plazos: false,
        id_categoria: '',
        plazos: {taller: [1,2,3,4,5,6,7,8,9], diplomado: [1,2,3,4,5,6,7,8,9]},
        plazo: 1,
        costo_plazo: '',
        textplazos: '',
        textPlazosRevision: '',
        plazos_pagados: 1
    },
    watch: {
        usuario: {
            handler() {
                this.validarUsuario();
                //console.log(this.validacion_usuario);
            },
            deep: true,
        }
    },
    mounted:function(){
        console.log("Ok Vue.js");
        this.obtener_webinars ();
        if(id_curso) {
        	this.id_curso = id_curso;
            this. obtener_webinar();
        }
        
        
        // boton_editar_producto
       
    },

    methods: {
        validar_compra_repetida: function(id) {
            axios 
              .get(GLOBAL_APISERVER + '/private/webinars/validar_compra_repetida/?usuario='+id+'&webinar=' + this.fecha)
              .then(response => {
                if(response.data.response === "success") {
                  return Swal.fire({
                    title: '¡Atención!',
                    text: "Este usuario ya esta inscrito a este curso en esa fecha por favor elije otra",
                    icon: 'warning',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                  });
                }
              })
              .catch(error => {
                console.log(error);
              })
        },
        buscar_cupon: function(){
            
            this.precio.TOTAL =this.precio.COSTO;
            axios
            .get(GLOBAL_APISERVER + '/private/webinars/cupon_by_name/?cupon='+this.cupon.NOMBRE)
            .then(response => {
               /*  console.log(response); */
                if(response.data.response === "success"){
                    this.cupon= {};
                    this.response_cupon = {};
                
                this.cupon = response.data.data;
                this.cupon.VALIDAR=true;
                if(parseInt(this.precio.TOTAL) > this.cupon.MINIMO_COMPRA){
                if(this.cupon.TIPO == 'cantidad' ){
                    this.precio.TOTAL = this.precio.TOTAL-this.cupon.VALOR;
                    this.costo_plazo = parseFloat(this.precio.TOTAL / this.plazo).toFixed(2);
                    this.precio.porcentaje= parseFloat(this.cupon.VALOR).toFixed(2);
                    this.precio.TOTAL=parseFloat(this.precio.TOTAL).toFixed(2);
                    if(this.precio.TOTAL == 0) {this.plazo = 1; this.pago="5"; this.obtener_tipo()}
                    this.obtener_fechas_plazos();
                }else{
                    this.precio.porcentaje =  (this.precio.TOTAL*this.cupon.VALOR)/100;
                    this.precio.TOTAL  = this.precio.TOTAL-this.precio.porcentaje;
                    this.costo_plazo = parseFloat(this.precio.TOTAL / this.plazo).toFixed(2);
                    this.precio.porcentaje= parseFloat(this.precio.porcentaje).toFixed(2);
                    this.precio.TOTAL=parseFloat(this.precio.TOTAL).toFixed(2);
                    if(this.precio.TOTAL == 0) {this.plazo = 1; this.pago='5'; this.obtener_tipo();}
                    this.obtener_fechas_plazos();
                }
            }else{
                this.cupon= {};
                this.cupon.VALIDAR=false;
                this.cupon.TEXTO="no se cumple mínimo de compra";
             }

            }else{
                this.cupon= {};
                this.cupon.VALIDAR=false;
                if(response.data.response === "warning") {
                    this.response_cupon.response = "warning";
                    this.response_cupon.message = response.data.message;
                }
             }
            })
            .catch(function (error) {
                console.log(error);
                
            })


        },
        obtener_webinars: function() {            
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/cursos/no_borrados/'
                )
            .then(response => {
                              
                this.curso = response.data;                
                
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_webinar: function(){
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/nombre/?id='+this.id_curso
                )
            .then(response => {
              console.log(response);

                this.webinar=response.data.data.ID_WEBINAR;
                this.obtener_fechas();
                this.fecha=response.data.data.ID;
                this.obtener_precio();
                    
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        async esCongreso(id_curso) {
            const resp = await axios.get(`${GLOBAL_APISERVER}/public/webinars/comprobar_congreso/?id=${id_curso}`);
            console.log(resp);
            this.es_congreso = resp.data.data;
        },
        obtener_fechas: function() {
            //console.log(this.webinar);
            //console.log(this.curso);
            axios.get(GLOBAL_APISERVER + '/private/webinars/curso/?id='+this.webinar)
            .then(response => {
                if (response.data.response == "success") {
                    this.modalidad_asistencia = response.data.data.MODALIDAD_ASISTENCIA;
                    this.modalidad_seleccionada = 'zoom';
                }
            })
            .catch(function (error) {
                console.log(error);
            });

            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/fecha/?id='+this.webinar
                )
            .then(response => {
                if (response.data.response == "success") {
                    this.fechas = response.data.data;

                    for (var i = 0; i< this.fechas.length; i++) {
                        this.fechas[i].FECHA_INICIO = this.fechas[i].FECHA_INICIO.substr(0,10).split('-').reverse().join('/');
                    
                    }
                    if(this.fechas.length === 1) {
                        this.fecha =  this.fechas[0].ID;
                        this.obtener_precio();
                    }
                    let plazo = this.encontrar_plazo_curso(this.curso, this.webinar);
                    //console.log(plazo);
                    this.id_categoria = plazo.ID_CATEGORIA;
                    if(plazo.PLAZOS == "1" || plazo.PLAZOS == "0"){//agregue el or para evitar borrar codigo que podria ser reutilizado
                        this.val_plazos = true;
                    }else{
                        this.val_plazos = false;
                    }
                }else{
                    this.fechas = [];
                    this.fecha = null;
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        encontrar_plazo_curso: function(array, id_curso){
            for (let i = 0; i < array.length; i++) {
              const element = array[i];
              if (element.ID === id_curso) {
                return element;
              }
            }
            return -1;
        },
        obtener_precio: function() {
            this.esCongreso(this.fecha);
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/costo/?id='+this.fecha
                )
            .then(response => {
                this.plazo = 1;

                this.nom_web= response.data.data.NOMBRE;
                    
                this.precio = response.data.data;
                
                this.precio.PRECIO=this.precio.COSTO ;
                this.precio.CAMBIO=0;
                this.precio.TOTAL =this.precio.COSTO;
            
                this.costo= "$ "+this.precio.COSTO ;
              
                this.costo_plazo = parseFloat(this.precio.COSTO / this.plazo).toFixed(2);
                this.obtener_fechas_plazos();
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        calcular_costo_plazo: function(){
            this.costo_plazo = parseFloat(this.precio.TOTAL / this.plazo).toFixed(2);
            this.obtener_fechas_plazos();
        },
        obtener_fechas_plazos: function(){
            let fecha = new Date();
            let MesEnMilisegundos = 1000 * 60 * 60 * 24 * 7 * 4;
            this.textplazos = '';
            this.textPlazosRevision = '';

            for(i = 0; i < this.plazo; i++){
                if(i > 0){
                    fecha = fecha.getTime() + MesEnMilisegundos;
                    fecha = new Date(fecha);
                }
                this.textplazos +=`
                                <div class="col-4"></div>
                                <div class="col-4 d-flex justify-content-between">
                                    <span class="form-text text-muted">${fecha.toLocaleDateString()}:</span>
                                    <span class="form-text text-muted">${this.costo_plazo}</span>
                                </div>
                                <div class="col-4"></div>
                                `;
                this.textPlazosRevision +=`
                                <tr>
                                    <td class="font-weight-bold text-muted">${fecha.toLocaleDateString()}</td>
                                    <td class="font-weight-bold text-right">$ ${this.costo_plazo}</td>
                                </tr>
                                `;
            }
        },
        obtener_cambio: function() {
                if(this.val_plazos == true){
                    this.cambio=this.paga_con-this.costo_plazo;
                    this.cambio=parseFloat(this.cambio).toFixed(2);
                }else{
                    this.cambio=this.paga_con-this.precio.TOTAL;
                    this.cambio=parseFloat(this.cambio).toFixed(2);
                }
        },
        obtener_tipo: function() {
            
            if(this.pago=="1")
            {
                this.tipo="Efectivo"
                this.tipo_pago=""
                
            }
            if(this.pago=="2")
            {
                this.tipo="Tarjeta"
                this.tipo_pago="Debito"
                
            }
            if(this.pago=="3")
            {
                this.tipo="Tarjeta"
                this.tipo_pago="Credito"
            }
            if(this.pago=="4")
            {
                this.tipo="Transferencia"
                this.tipo_pago=""
            }
            if(this.pago=="5")
            {
                this.tipo="cupon"
                this.tipo_pago=""
            }
        
        },
        gestion_registro: async function(){
            
            //no hay usuario de webinar, guárdalo,
            if(!this.usuario.ID) {
                await this.guardar_usuario();
            //el usuario de webinar no tiene un id de usuario público
            } else if(!this.usuario.ID_USUARIO_PUBLICO) {
                await this.guardarUsuarioPublico(this.usuario);
            }
            if(this.val_plazos == true){
                await this.insertar_pago_plazos();
            }else{
                await this.insertar_pago();
            }

            // if(this.usuario.ID){
            //     th.insertar_pago();
            
            // }else{
            //      this.guardar_usuario();
                
            //  }

        },
        guardar_usuario: async function() {
        
            let post_data = {
                NOMBRE: this.usuario.NOMBRE,
                APELLIDOS: '',
                EMAIL: this.usuario.EMAIL,
                TELEFONO: this.usuario.TELEFONO,
            }

            const respUsuario = await axios.post(GLOBAL_APISERVER + '/public/webinars/cliente/', post_data)
            console.log(respUsuario);
            if(respUsuario.data.response === 'success') {
                this.usuario.ID = respUsuario.data.id;
                await this.guardarUsuarioPublico(this.usuario)
            }
        },
        async guardarUsuarioPublico (usuario) {
            const post_data = {
                NOMBRE: usuario.NOMBRE,
                EMAIL: usuario.EMAIL,
                TELEFONO: usuario.TELEFONO,
            };
            console.log(post_data);
        //ya maneja la inserción de un usuario público, o la actualización del usuario de webinar
            const respUsuarioPublico = await axios.post(
                `${GLOBAL_APISERVER}/public/webinars/post/usuario_publico_webinar/`,
            post_data);
            this.restablecerContraseña_nuevo();
        },
        obtener_usuario_by_email: async function() {
            this.usuario.ID= null;
            this.usuario.ID_USUARIO_PUBLICO = null;
            const respGetUsuario = await axios.get(
                GLOBAL_APISERVER + '/private/webinars/cliente_val/?email='+this.usuario.EMAIL
            );
            if(respGetUsuario.data.response === 'success') {
                this.usuario = respGetUsuario.data.data;
            }
            //console.log(this.usuario);
            
        },
        uso_cupon:async function(id){
            let th = this;
            let put_data = {
                ID: id
            }
            
            await axios.put(`${GLOBAL_APISERVER}/private/webinars/cupon_uso/`,
            put_data) .then(function(response) {
            
            
            })
            .catch(function(error){
                console.log(error);
            });

        },
        insertar_pago: async function() {
            let th = this
            let cupon = null;
            if (this.cupon.ID) {
                cupon = {};
                cupon.CUPON = this.cupon.CUPON;
                cupon.TIPO = this.cupon.TIPO;
                cupon.VALOR = this.cupon.VALOR;
                await this.uso_cupon(this.cupon.ID);
                cupon = JSON.stringify(cupon);

            }

            console.log("fecha", this.fecha);

            let post_data = {
                ID_WEBINAR: this.fecha,
                ID_USUARIO: this.usuario.ID,
                MODALIDAD_ASISTENCIA: this.modalidad_seleccionada,
                TIPO_DE_PAGO: this.tipo,
                TOTAL: this.precio.TOTAL,
                PAGA_CON: this.paga_con,
                CAMBIO: this.cambio,
                TIPO_TARJETA: this.tipo_pago,
                FOLIO_BAUCHER: this.folio,
                BANCO: this.banco,
                CUENTA: this.cuenta,
                REFERENCIA: this.referencia,
                FECHA: this.date,
                HORA: this.hora,
                CUPON: cupon,
                STATUS: "pagada",
                LUGAR_INSCRIPCION: "panel"
            }


            //console.log(post_data);
            const respPago = await axios.post(GLOBAL_APISERVER + '/private/webinars/pago/?id=' + this.webinar, post_data);
            console.log("respago:", respPago);
            if (respPago.data.response === 'success') {
                await this.showAlert({icon: 'success', title: '¡Excelente!', text: 'Usuario inscrito'});
                await this.sendEmailBienvenida();
                location.reload(true);
            } else if(respPago.data.response === 'warning') {
                await this.showAlert({icon: 'warning', title: 'Algo salió mal', text: respPago.data.message});
            } else {
                await this.showAlert({icon: 'error', title: 'Algo salió mal', text: respPago.data.message});
            }
        
        },
        insertar_pago_plazos: async function(){
            let obj_saldo = {};

            obj_saldo.TIPO_DESCUENTO = null;
            obj_saldo.CANTIDAD_DESCUENTO = null;

            let cupon = null;
            if (this.cupon.ID) {
                obj_saldo.TIPO_DESCUENTO = "Descuento";
                if(this.cupon.TIPO == "porcentaje"){
                    obj_saldo.CANTIDAD_DESCUENTO = this.cupon.VALOR + "%";
                }else{
                    obj_saldo.CANTIDAD_DESCUENTO = this.cupon.VALOR;
                }
                cupon = {};
                cupon.CUPON = this.cupon.CUPON;
                cupon.TIPO = this.cupon.TIPO;
                cupon.VALOR = this.cupon.VALOR;
                await this.uso_cupon(this.cupon.ID);
                cupon = JSON.stringify(cupon);
            }

            let post_data = {
                ID_WEBINAR: this.fecha,
                ID_USUARIO: this.usuario.ID,
                MODALIDAD_ASISTENCIA: this.modalidad_seleccionada,
                TIPO_DE_PAGO: "plazos",
                CUPON: cupon,
                TOTAL: this.precio.TOTAL,
                PAGA_CON: null,
                CAMBIO: null,
                TIPO_TARJETA: null,
                FOLIO_BAUCHER: null,
                BANCO: null,
                CUENTA: null,
                REFERENCIA: null,
                FECHA: null,
                HORA: null,
                STATUS: "creada",
                LUGAR_INSCRIPCION: "panel"
            }

            obj_saldo.ID_USUARIO = this.usuario.ID;
            obj_saldo.ID_WEBINAR = this.fecha;
            obj_saldo.SALDO_INICIAL = -1 * this.precio.TOTAL;
            obj_saldo.SALDO_INICIAL += ".00";
            obj_saldo.SALDO_TOTAL = -1 * this.precio.TOTAL;
            obj_saldo.SALDO_TOTAL+= ".00";
            obj_saldo.PLAZOS = this.plazo;
            if(this.precio.TOTAL == "0.00"){
                obj_saldo.PLAZOS = '1';
            }

            //console.log(post_data);
            //console.log(obj_saldo);
            let respPago = await axios.post(GLOBAL_APISERVER + '/private/webinars/pago/?id=' + this.webinar, post_data);
            if (respPago.data.response === 'success') {
                let respSaldo = await axios.post(GLOBAL_APISERVER + '/private/webinars/saldo/inscripcion/', obj_saldo);
                if(respSaldo.data.id_saldo != "" && respSaldo.data.id_saldo != null){
                    let obj_sdetalles = {};
                    obj_sdetalles.PLAZOS = [];
                    obj_sdetalles.ID_PAGO = respPago.data.id;
                    obj_sdetalles.PLAZOS_PAGADOS = this.plazos_pagados;

                    let fecha = new Date();
                    let MesEnMilisegundos = 1000 * 60 * 60 * 24 * 7 * 4;
                    let map = {
                        dd: fecha.getDate(),
                        mm: fecha.getMonth() + 1,
                        yyyy: fecha.getFullYear()
                    }
                    let formato = 'yyyy-mm-dd';

                    let forma_pago = null;
                    let cuenta = ""; 
                    if(this.pago=="1"){
                        forma_pago = "efectivo";
                        cuenta = "";
                    }
                    if(this.pago=="2"){
                        forma_pago = this.folio;
                        cuenta = "";                     
                    }
                    if(this.pago=="3"){
                        forma_pago = this.folio;
                        cuenta = "";
                    }
                    if(this.pago=="4"){
                        forma_pago = this.referencia;
                        cuenta = this.cuenta;
                    }

                    if(this.precio.TOTAL == "0.00"){
                        let objTemp = {};
                        objTemp.ID_SALDO = respSaldo.data.id_saldo;
                        objTemp.MONTO = this.costo_plazo;
                        objTemp.ID_PAGO = forma_pago;
                        objTemp.CUENTA = cuenta;
                        objTemp.FECHA_PAGO = formato.replace(/dd|mm|yyyy/gi, matched => map[matched]);
                        objTemp.PAGO = "aprobado";
                        objTemp.LUGAR_COBRO = "panel";
                        obj_sdetalles.PLAZOS[0] = objTemp;
                    }else{
                        for(i = 0; i < this.plazo; i++){
                            if(i > 0){
                                fecha = fecha.getTime() + MesEnMilisegundos;
                                fecha = new Date(fecha);
                                map = {
                                dd: fecha.getDate(),
                                mm: fecha.getMonth() + 1,
                                yyyy: fecha.getFullYear()
                                }
                            }
                            let objTemp = {};
                            objTemp.ID_SALDO = respSaldo.data.id_saldo;
                            objTemp.MONTO = this.costo_plazo;
                            if(i < this.plazos_pagados){
                                objTemp.ID_PAGO = forma_pago;
                                objTemp.CUENTA = cuenta;
                                objTemp.PAGO = "aprobado";
                            }else{
                                objTemp.ID_PAGO = null;
                                objTemp.CUENTA = "";
                                objTemp.PAGO = "pendiente";
                            }
                            objTemp.FECHA_PAGO = formato.replace(/dd|mm|yyyy/gi, matched => map[matched]);
                            objTemp.LUGAR_COBRO = "panel";
                            obj_sdetalles.PLAZOS[i] = objTemp;
                        }
                    }
                    let respSaldoDetalle = await axios.post(GLOBAL_APISERVER + '/private/webinars/saldo/detalle/plazos/', obj_sdetalles);
                    if (respSaldoDetalle.data.ids.length > 0) {
                        await this.showAlert({icon: 'success', title: '¡Excelente!', text: 'Usuario inscrito'});
                        await this.sendEmailBienvenida();
                        location.reload(true);
                    }else{
                        Swal.fire({
                        title: "Atención!",
                        text: "Algo saló mal por favor vuelve a intentarlo",
                        icon: "error",
                        comfirmButtonText: "Ok"
                        });
                    }
                }else{
                    await this.showAlert({icon: 'warning', title: 'Algo salió mal', text: "Vuelve a intentarlo"});
                }
            } else if(respPago.data.response === 'warning') {
                await this.showAlert({icon: 'warning', title: 'Algo salió mal', text: respPago.data.message});
            } else {
                await this.showAlert({icon: 'error', title: 'Algo salió mal', text: respPago.data.message});
            }
        },
        async showAlert(opts) {
            return await Swal.fire(opts);
        },
        async sendEmailBienvenida() {
            const post_data = {
                NOMBRE_CURSO: this.nom_web, //webinars y congreso
                FECHA_INICIO: this.precio.FECHA_INICIO //solo webinars de momento
            };
            let template = this.es_congreso ? "bienvenida-congreso" : "bienvenida";
            const respEmail = await axios.post(
                `${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=${this.usuario.EMAIL}&template=${template}`,
            post_data);
            //console.log(respEmail);
            if(respEmail.data.response === 'success') {
                await this.showAlert({
                    icon: 'success',
                    title: '¡Correo enviado!',
                    text: 'La inscripción fue exitosa, se ha enviado un email de bienvenida'
                });
            }
        },
        validarUsuario() {
            const emailRex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

            const validarEmail = emailRex.test(this.usuario.EMAIL);

            this.validacion_usuario = validarEmail &&
                                    this.usuario.TELEFONO?.length > 0 &&
                                    this.usuario.NOMBRE?.length > 0;
        },
        async restablecerContraseña() {
            //console.log(`Restableciendo contraseña`);
            if(!this.usuario.ID) {
                await this.guardar_usuario();
            } else if(!this.usuario.ID_USUARIO) {
                await this.guardarUsuarioPublico(this.usuario);
            }

            const url = `${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${this.usuario.EMAIL}`;
            const resResetPassword = await axios.get(url);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                const sendMailPassword = await this.sendEmailRecuperarPassword(data);
                if(sendMailPassword.data.response === 'success') {
                    await this.showAlert({
                        icon: 'success',
                        title: 'Se ha enviado el correo',
                        text: 'Le hemos envíado un correo para asignar su contraseña'
                    });
                }
            }
        },
        async restablecerContraseña_nuevo() {
            //console.log(`Restableciendo contraseña`);
        

            const url = `${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${this.usuario.EMAIL}`;
            const resResetPassword = await axios.get(url);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                const sendMailPassword = await this.sendEmailRecuperarPassword(data);
                
            }
        },
        async sendEmailRecuperarPassword(data) {
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.usuario.EMAIL}`
            console.log(data);
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=4527494&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;

            const resSendEmail = await axios.get(url);
            
            return resSendEmail;
        }
    }



});