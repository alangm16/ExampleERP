axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let vue_app = new Vue({
    el: "#vue-content",
    data: {
        message: "Hello from Vue :)",
        nombresWebinars:[],
        fechasWebinars:[],
        emailsUsuarios:[],
        //subjectEmail: "Notificación webinar",
        idWebinar: '',
        nameWebinar: '',
        formPrel:{
            idWeb: '',
            nombre: ''
        },
        formFinal:{
            webinar: '',
            texto: ''
        }
    },
    mounted: async function(){
        this.init();
        this.get_webinars_nombres();
    },
    methods:{
        init: function(){
            console.log("Hello from Vue :)");
        },
        get_webinars_nombres: async function(){
            axios.get(GLOBAL_APISERVER + '/private/webinars/cursos/no_borrados/')
            .then(response => {
                this.nombresWebinars = response.data.data
            })
            .catch(function (error){
                console.log(error);
            });
        },
        get_webinars_fechas: async function(idWebinar){
            axios.get(GLOBAL_APISERVER + '/private/webinars/fechas/?id='+idWebinar)
            .then(response => {
                this.fechasWebinars = response.data.data
                if(response.data.message === "No se encuentran datos con estos parámetros"){
                    Swal.fire("Cuidado","Este webinar no tiene fechas","warning");
                }
            })
            .catch(function (error){
                console.log(error);
            });
        },
        guardar: async function(){
            await axios.post(GLOBAL_APISERVER + '/private/webinars/notificaciones', this.formFinal)
            .then(function(response){
                if(response.data.response == "success"){
                    this.errors_inputs = [];
                    Swal.fire("¡Excelente!","Notificación agregada correctamente","success");
                }else if (response.data.response === 'warning') {
                    const {message, errors} = response.data;
                    th.errors_inputs = errors;

                    toastr.warning(`${message}`);
                }else{
                    console.log(response.data);
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
            await this.sendEmailToUsers();
            setTimeout(location.href = "./?view=webinars-ver-notificaciones&menu=webinars-ver-notificaciones", 3000);
        },
        fechasGet: function(){
            this.get_webinars_fechas(this.formPrel.idWeb);
            this.getNameWebinarId(this.formPrel.idWeb);
        },
        emailsGet: function(){
            this.getEmailsUsuarios(this.formFinal.webinar);
        },
        getEmailsUsuarios: async function(id){
            let arrayEmail = [];
            await axios.get(GLOBAL_APISERVER + '/private/webinars/notificaciones/emails_usuarios/?id='+id)
            .then(response => {
                //console.table(response.data.data);
                for(var i = 0; i < response.data.data.length; i++){
                    arrayEmail.push(response.data.data[i].EMAIL);
                }
                this.emailsUsuarios = arrayEmail;
            })
            .catch(function (error){
                console.log(error);
            });
        },
        sendEmailToUsers: async function(){
            await axios.post(GLOBAL_APISERVER + '/public/website/email_notificacion/ffl/?webinar='+this.nameWebinar+'&notificacion='+this.formFinal.texto+'&correos='+this.emailsUsuarios+'&asuntoEmail='+this.nameWebinar)
            .then(function(response){
                console.log(response);
            })
            .catch(function(error){
                console.log(error);
            });
        },
        getNameWebinarId: async function(id){
            await axios.get(GLOBAL_APISERVER + '/private/webinars/curso/?id='+id)
            .then(response => {
                //console.log(response);
                this.nameWebinar = response.data.data.NOMBRE;
            })
            .catch(function (error){
                console.log(error);
            });
        }
    }
})