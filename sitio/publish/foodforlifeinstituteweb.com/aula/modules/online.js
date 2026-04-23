axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        email: '',
        id_usuario: '',
        id_curso: '',
        curso: {},
        modulos: [],
        repo: '',
        total: 0,
        LINK: '',
        porcentaje: 50,
    },

    async mounted()
    {
        this.email = email;
        await this.obtener_id_web_usuario();
        await this.obtener_curso_by_permalink();
        this.repo = global_public_repo;
    },
    methods:
    {
        async obtener_id_web_usuario()
        {
            const res_id = await axios.get(global_apiserver + "/public/webinars/usuario_by_email/?email=" + email);
            if(res_id.data.response === 'success')
            {
                this.id_usuario = res_id.data.data.ID;
            }
        },

        obtener_curso_by_permalink: async function()
        {
            await axios.get(global_apiserver + "/public/cursos/curso_by_permalink/?permalink=" + permalink).then(response =>
            {
                if(response.data.response === 'success')
                {
                    this.curso = response.data.data;
                    document.querySelector('.online-course-header').setAttribute('data-course-title', response.data.data.NOMBRE);
                    this.id_curso = response.data.data.ID;
                    this.obtener_modulos_by_curso();
                }
            }).catch(error =>
            {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo obtener el curso. Por favor, inténtalo de nuevo más tarde.',
                    confirmButtonText: 'Aceptar'
                });
            });
        },

        obtener_modulos_by_curso: async function()
        {
            await axios.get(global_apiserver + "/public/cursos/modulos_curso/?id_curso=" + this.id_curso + "&id_usuario=" + this.id_usuario).then(response =>
            {
                if(response.data.response === 'success')
                {
                    response.data.data.sort((a, b) =>
                    {
                        return a.ORDEN - b.ORDEN;
                    });
                    this.modulos = response.data.data;
                    this.total = response.data.total;
                    this.LINK = this.modulos[0].CLASES.ID_CLASE;
                }
            }).catch(error =>
            {
                console.error("Error al obtener los módulos del curso:", error);
            });
        },

        getModuleClass(porcentaje)
        {
            if(porcentaje === 100)
            {
                return 'completed';
            }
            else if(porcentaje > 0)
            {
                return 'in-progress';
            }
            else
            {
                return 'pending';
            }
        },

        getStatusClass(porcentaje)
        {
            if(porcentaje === 100)
            {
                return 'online-status-completed';
            }
            else if(porcentaje > 0)
            {
                return 'online-status-progress';
            }
            else
            {
                return 'online-status-pending';
            }
        },

        getStatusText(porcentaje)
        {
            if(porcentaje === 100)
            {
                return 'Completado';
            }
            else if(porcentaje > 0)
            {
                return 'En progreso';
            }
            else
            {
                return 'Disponible';
            }
        },

        getNextModuleLink()
        {
            const next_module = this.modulos.find(modulo => modulo.porcentaje < 100);
            return next_module ? next_module.CLASES.ID_CLASE : this.LINK;
        },

        formatPercentage(porcentaje)
        {
            return Math.round(porcentaje) + '%';
        },

        hasManual()
        {
            return this.curso.MANUAL_PDF && this.curso.MANUAL_PDF !== null && this.curso.MANUAL_PDF !== '';
        },

        go_back()
        {
          window.history.back();
        },
    }
});
