axios.defaults.headers.common['token'] = global_token; // for all requests

const appVue = new Vue({
    el: '#vue-content',
    data: {
        permalink: '',
        user: null,
        aviso_privacidad: { scroll: false, value: false },
        caracteres: 0,
        color: 'black',
        title_select_color: "",
    },
    watch: {
        user: {
            handler(newValue, oldValue) {
            //console.log("user: ",newValue.PUESTO.length);
            if(!newValue) this.caracteres = 0;
            else this.caracteres = newValue.PUESTO.length;
            
            if(this.caracteres == 40){
                this.color = 'red';
            }else{
                this.color = 'black';
            }
            },
            deep: true

        }
    },
    async mounted() {
        this.permalink = permalink;
        await this.getUser();
        await this.validarAvisoPrivacidad();
    },
    methods: {
        onScroll ({ target: { scrollTop, clientHeight, scrollHeight }}) {
            if (scrollTop + clientHeight + .5  >= scrollHeight) {
              this.aviso_privacidad.scroll = true;
            }
        },
        async aceptarAvisoPrivacidad () {
            if(!this.aviso_privacidad.value) return Swal.fire("¡Atención!","Acepta los terminos y condiciones","warning");
            const respEditarTerCon = await axios.patch(global_apiserver + '/public/buzzmexico/usuario/aviso_privacidad/?usuario=' + this.user.ID);
            if (respEditarTerCon.data.response === 'success') {
                await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Términos y Condiciones aceptados' })
                $("#modal-primer-inicio-sesion").modal("hide");
                this.getUser();
            }else if(respEditarTerCon.data.response === 'warning') {
                await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: respEditarTerCon.data.message });
            }
             else {
                await this.showAlert({ icon: 'error', title: '¡Algo está mal!', text: 'Ha ocurrido un error, intenta nuevamente más tarde' })
            }
        },
        async validarAvisoPrivacidad () {
            if (this.user.AVISO_PRIVACIDAD != 1) {
                $("#modal-primer-inicio-sesion").modal("show");
                return false;
            }
            return true;
        },
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
          const { ID, FOTO, PERMALINK_PROFILE, NOMBRE, PUESTO, COLOR, AVISO_PRIVACIDAD, EMPRESA } = resUser.data.data;
          const EMPRESA_ID = (resUser.data.data.EMPRESA_ID === null) ? false : true;
          this.title_select_color = (resUser.data.data.EMPRESA_ID === null) ? "" : `${EMPRESA} ha establecido este color para todos los perfiles`;
            this.user = { ID, EMPRESA_ID, FOTO, PERMALINK_PROFILE, NOMBRE, PUESTO, COLOR, AVISO_PRIVACIDAD };
            this.caracteres = this.user.PUESTO.length;
            if(this.caracteres == 40 ){
                this.color = 'red';
            }
            if(this.user.FOTO) {
                $(".img-panel-sesion").attr("src",`${global_public_repo}/${this.user.FOTO}`);
            }
            if(this.user.PERMALINK_PROFILE) $(".buzz-profile").attr("href", `../${this.user.PERMALINK_PROFILE}`)

        },
        async guardarDatos() {
            //validar terminos y condiciones
            let val = await this.validarAvisoPrivacidad();
            if(!val) return;
            //modificando usuario
            await this.uploadUser();
        },

        async uploadUser() {
            const put_data = {
                ID: this.user.ID,
                NOMBRE: this.user.NOMBRE,
                PUESTO: this.user.PUESTO,
                COLOR: this.user.COLOR,
                SECCION: "configuracion-perfil"
            };
            const respEditar = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            if (respEditar.data.response === 'success') {
                await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Tus datos se han actualizado correctamente' })
            }else if(respEditar.data.response === 'warning') {
                await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: respEditar.data.message });
            }
             else {
                await this.showAlert({ icon: 'error', title: '¡Algo está mal!', text: 'Ha ocurrido un error, intenta nuevamente más tarde' })
            }
            window.location = '';
        },
        validar_prefijo_url: function(value, opcion = "") {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" + value; 
                if(opcion === "pagina_web") this.user.PAGINA_WEB = url;
            } 
        },
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        verificarCambio: async function() {
            const put_data = {
                ID: this.user.ID,
                NOMBRE: this.user.NOMBRE,
                PUESTO: this.user.PUESTO,
                COLOR: this.user.COLOR,
                SECCION: "configuracion-perfil"
            };
            const response = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            return response;
        }
    },
});