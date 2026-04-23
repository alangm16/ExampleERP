axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
  el: '#app',
  data: 
  {
      id_usuario: '',
      id_alumno:'',
      cursos: {
        CURSOS:[],
        WEBINARS:[]
      },
      loading: false,
      curso_abierto: null, 
      repo: '',
  },
  async mounted() 
  {
    this.repo = global_public_repo;
    await this.obtener_id_web_usuario();
    await this.fetchCursos();
    await this.info_usuario();
  },
  methods: {
    async fetchCursos() {
      this.loading = true;

      const response = await axios.get(global_apiserver+"/public/cursos/obtener_cursos_webinars_entregas_usuario/?id_usuario="+ this.id_usuario);
      const data = response.data;

      const todos_cursos = data.data.CURSOS.concat(data.data.WEBINARS);
      
      const cursos_con_tareas = [];
      const cursos_sin_tareas = [];
      
      todos_cursos.forEach(curso => {
          const tiene_tareas = curso.CLASES && curso.CLASES.some(clase => 
              clase.TAREAS && clase.TAREAS.length > 0
          );
          
          if(tiene_tareas) {
              cursos_con_tareas.push(curso);
          } else {
              cursos_sin_tareas.push(curso);
          }
      });
      
      // Reordenar: primero cursos con tareas, luego cursos sin tareas
      this.cursos = cursos_con_tareas.concat(cursos_sin_tareas);
      
      this.loading = false;
    },

    toggleCurso(id,id_fecha) {
      const curso_key = id_fecha ? `${id}_${id_fecha}` : id;
      this.curso_abierto = this.curso_abierto === curso_key ? null : curso_key;

    },

    goToClase(tarea) {
      localStorage.setItem("tarea", JSON.stringify(tarea));
      
      if(tarea.ID_CLASE && tarea.ID_WEBINAR_DETALLE && tarea.TITULO_CLASE)
      {
          location.href = 'clases-activas?id_clase=' + tarea.ID_CLASE + '&id_fecha=' + tarea.ID_WEBINAR_DETALLE + '&titulo_clase=' + tarea.TITULO_CLASE;
      }
      else
      {
          location.href = 'clase/' + tarea.ID;
      }
    },
    formatFecha(fecha_str) {
    if (!fecha_str) return '';
    const fecha = new Date(fecha_str.replace(' ', 'T')); 
    if (isNaN(fecha)) return fecha_str;
    const opciones = {
      year: 'numeric',
      month: 'long',  
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    };

    return fecha.toLocaleDateString('es-ES', opciones);
    },
    calcularTotalesTareas(curso) {
    if (!curso.CLASES) return { entregados: 0, total: 0 };

    let entregados = 0;
    let total = 0;
    let porcentaje = 0;

    curso.CLASES.forEach(clase => {
      entregados += clase.TOTAL_TAREAS_ENTREGADAS || 0;
      total += clase.TOTAL_TAREAS || 0;
    });
    porcentaje = Math.round((entregados/total)*100); 

    return { entregados, total, porcentaje };
    },
    getImage(imagen){
      return this.repo +'/'+imagen;
    },
    async obtener_id_web_usuario()
    {
      const res_id = await axios.get(global_apiserver + "/public/webinars/usuario_by_email/?email=" + email);
        if(res_id.data.response === 'success')
        {
          this.id_usuario = res_id.data.data.ID;
        }
    },

    info_usuario: async function() {
      try {
        const response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + email);
        this.id_alumno = response.data.data.ID;
      } catch (error) {
        console.error('Error al cargar usuario:', error);
      }
    },
    mostrarFecha_sin_hrs(fecha) {
    if (fecha) {
      return `${fecha.split(" ")[0]}`;
    }
    return '';
    }
  },
});