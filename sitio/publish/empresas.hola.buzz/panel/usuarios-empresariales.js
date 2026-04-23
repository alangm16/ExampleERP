axios.defaults.headers.common['token'] = global_token;

const appVue = new Vue({
    el: '#vue-content',
    data: {
        permalink: window.permalinkEmpresa,
        allUsuarios : [],
        usuarios:[],
        ordenAscendente: true,  // Estado para controlar la dirección de ordenación
        buscador : ""
    },
    mounted: async function () {
        const empresa_id = await this.get_empresa_id();
        await this.getUsuarios(empresa_id);
        if (localStorage.getItem('usuariosModificados') === 'true') {
            window.location.reload();
            localStorage.removeItem('usuariosModificados'); // Limpia la bandera
        }
    },
    computed: {
        usuariosOrdenados() {
            return this.usuarios.slice().sort((a, b) => {
                const fechaA = new Date(a.FECHA_CREACION);
                const fechaB = new Date(b.FECHA_CREACION);
                if (this.ordenAscendente) {
                    return fechaA - fechaB;
                } else {
                    return fechaB - fechaA;
                }
            });
        }
    },
    watch : {
        buscador : async function (valor){
            if(valor === ""){
                this.usuarios = this.allUsuarios;
            }else{
                this.usuarios = this.allUsuarios?.filter((u) => {
                    const valorLowerCase = valor.toLowerCase();
                    const permalink = u?.PERMALINK?.toLowerCase()?.includes(valorLowerCase);
                    const nombre = u?.NOMBRE?.toLowerCase()?.includes(valorLowerCase);
                    const email = u?.EMAIL?.toLowerCase()?.includes(valorLowerCase);
                    const puesto = u?.PUESTO?.toLowerCase()?.includes(valorLowerCase);
                    if(permalink || nombre || email || puesto){
                        return u;
                    }
                })
            }
        }
    },
    methods: {
        get_empresa_id: async function() {
            console.log(this.permalink);
            try {
                let response = await axios.get(global_apiserver + "/public/buzzmexico/empresa/?permalink=" + this.permalink);
                let idEmpresa = response.data.data.ID;
                console.log(idEmpresa);
                return idEmpresa;
            } catch (error) {
                console.log(error);
                return null;
            }   
        },
        getUsuarios: async function(empresa_id){
            console.log(empresa_id);
            let th = this;

            let response = await axios.get(global_apiserver + '/public/buzzmexico/empresa/obtener_usuarios/?idEmpresa=' + empresa_id);
            th.usuarios = response.data.data;
            th.allUsuarios = response.data.data;
            for (var i = 0; i < th.usuarios.length; i++) {
                th.usuarios[i].FECHA_CREACION = th.usuarios[i].FECHA_CREACION.substr(0, 10).split('-').reverse().join('/');
            }
            console.log(th.usuarios);
        },
        ordenarPorFecha() {
            this.ordenAscendente = !this.ordenAscendente;

            this.usuarios.sort((a, b) => {
                const fechaA = new Date(a.FECHA_CREACION.split('/').reverse().join('-'));
                const fechaB = new Date(b.FECHA_CREACION.split('/').reverse().join('-'));
        
                if (this.ordenAscendente) {
                    return fechaA - fechaB; 
                } else {
                    return fechaB - fechaA; 
                }
            });
        },
        applyHoverColor(event) {
            event.target.style.backgroundColor = '#fff';
            event.target.style.color = '#000000';
        },
        removeHoverColor(event) {
            event.target.style.backgroundColor = '#3674f5';
            event.target.style.border = '#5d87ff';
            event.target.style.color = '#fff';
        },
    }
});


