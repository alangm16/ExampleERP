axios.defaults.headers.common['token'] = global_token;

var appModalRegistro = new Vue(
{
    el: '#vue-course',
    data:
    {
        contrasenaCoincide: true,
        tieneCurso: false,
        datos_curso: [],
        registro: {}
    },

    mounted: async function()
    {
        let th = this;
        await this.getInfoCurso();
        await this.verificarCompra();
        this.formularioRegistro();
        this.configurarVideo();
    },

    methods:
    {
        configurarVideo: function()
        {
            const video = document.querySelector('.contenedorvideo video');
            if(video)
            {
                video.muted = true;
                video.setAttribute('muted', '');
                video.addEventListener('loadedmetadata', function()
                {
                    this.muted = true;
                });
            }
        },

        formularioRegistro: async function()
        {
            const btnSesion = document.querySelector("#btnSesion")
            const btnSesionMobile = document.querySelector("#btnSesionMobile")
            const btncerrar = document.querySelector("#btncerrar")
            const btncerrar2 = document.querySelector("#btncerrar2")
            const btncerrar3 = document.querySelector("#btncerrar3")
            const btncerrar4 = document.querySelector("#btncerrar4")
            const modal = document.querySelector("#modal")
            const modal2 = document.querySelector("#modal2")
            const modal3 = document.querySelector("#modal3")
            const modal4 = document.querySelector("#modal4")
            btnSesion.addEventListener("click", () =>
            {
                modal.showModal();
            })
            btnSesionMobile.addEventListener("click", () =>
            {
                modal3.showModal();
            })
            btncerrar.addEventListener("click", () =>
            {
                modal.close();
            })
            btncerrar2.addEventListener("click", () =>
            {
                modal2.close();
            })
            btncerrar3.addEventListener("click", () =>
            {
                modal3.close();
            })
            btncerrar4.addEventListener("click", () =>
            {
                modal4.close();
            })
        },
        validarContraseña: async function()
        {
            this.contrasenaCoincide = this.registro.CONTRASENA === this.registro.CONTRASENA_CONFIRMA;
        },

        agregarUsuario: async function()
        {
            const response = await axios.post(`${global_apiserver}/public/elearning/nuevo_usuario/`, this.registro);
            if(response.data.response == "success")
            {
                Swal.fire(
                {
                    icon: 'success',
                    title: response.data.title,
                    html: response.data.message
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message
                });
            }
            document.querySelector("#modal2").close();
        },

        verificarCompra: async function()
        {
            if(!logged || !this.datos_curso || !this.datos_curso.ID)
            {
                return;
            }
            if(typeof id_alumno !== 'undefined' && id_alumno)
            {
                const res = await axios.get(global_apiserver + '/public/elearning/cursos_by_alumno/?ID_ALUMNO=' + encodeURIComponent(id_alumno));
                if(res.data && res.data.response == "success" && Array.isArray(res.data.data))
                {
                    const curso_inscrito = res.data.data.find(function(c) { return c.ID == this.datos_curso.ID && c.INSCRIPCION == 'pagada'; }.bind(this));
                    if(curso_inscrito)
                    {
                        this.tieneCurso = true;
                        return;
                    }
                }
            }
            if(!email)
            {
                return;
            }
            const response = await axios.get(global_apiserver + '/public/webinars/usuario_validar/?email=' + encodeURIComponent(email));
            const data = response.data && response.data.data;
            if(!Array.isArray(data) || !data.length || !data[0].ID)
            {
                return;
            }
            const id_webinar = data[0].ID;
            const res_compra = await axios.get(global_apiserver + '/public/cursos/compra_repetida/?usuario=' + id_webinar + '&curso=' + this.datos_curso.ID);
            if(res_compra.data && res_compra.data.response == "success")
            {
                this.tieneCurso = true;
            }
        },

        getInfoCurso: async function()
        {
            await axios.get(global_apiserver + '/public/cursos/curso_by_permalink/?permalink=educacion-emocional-matea').then(response =>
            {
                if(response.data.response == "success")
                {
                    this.datos_curso = response.data.data
                }
                else
                {
                    Swal.fire(
                    {
                        title: "Atención!",
                        text: "Error al conseguir la información del curso, avisa al administrador",
                        icon: "error",
                    })
                }
            })
        },

    }
});

var appPotenciadores = new Vue(
{
    el: '#vue-potenciadores',
    data:
    {
        potenciadores_activos: false,
        potenciadores_clases: []
    },

    mounted: async function()
    {
        await this.getPotenciadoresInfo();
    },

    methods:
    {
        getPotenciadoresInfo: async function()
        {
            const response = await axios.get(global_apiserver + '/public/elearning/potenciadores_info/');
            if(response.data.response == "success")
            {
                this.potenciadores_activos = response.data.potenciadores_activos;
                this.potenciadores_clases = response.data.potenciadores_clases || [];
            }
        }
    }
});
