axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['global_reposerver'] = global_reposerver;

var app = new Vue(
{
    el: '#vue-start',
    data:
    {
        cursos: [],
        firstClass: [],
        repo: global_reposerver,
        progreso: 0,
        id_usuario: null,
        popup_insight: null,
        logo_insight_url: "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/20260120183657af5980ee89f51d924e2bfd7e6b8d9c3e.jpg"
    },

    created()
    {},

    mounted: async function()
    {
        await this.getCursos();
        await this.progresoCurso();
        await this.getFirstClass();
        await this.getPopupInsight();
    },

    methods:
    {
        getCursos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/cursos_by_alumno/?ID_ALUMNO=` + id_alumno)
            this.cursos = response.data.data;
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            }
        },

        progresoCurso: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/progreso_curso_by_alumno/?ID_ALUMNO=${id_alumno}&ID_CURSO=${this.cursos[0].ID}`);
            this.progreso = parseFloat(parseFloat(response.data.data).toFixed(2));
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: response.data.title,
                        html: response.data.message
                    });
                }
            }
        },

        getFirstClass: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/first_class_curso/`);
            this.firstClass = response.data.data;
            if(response.data.response !== 'success')
            {
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: response.data.title,
                        html: response.data.message
                    });
                }
            }
        },

        setMarker: async function()
        {
            localStorage.setItem('activeClassId', this.firstClass.ID);
        },

        getPopupInsight: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/website/popup-by-vista/?ID_VISTA=62`);
            if(response.data.response == "success" && response.data.data)
            {
                this.popup_insight = response.data.data;
            }
        },

        ruta_a_imagen: function(nombre_imagen)
        {
            return global_reposerver + "/public/" + nombre_imagen;
        },
    }
});
