axios.defaults.headers.common['token'] = global_token;
new Vue(
{
    el: '#vue-app-tienda',
    data:
    {
        cursos: [],
        filtro: [],
        masterclass: [],
        cursosPracticos: [],
        cursosTeoricosPregrabados: [],
        cursosAMostrar: [],
        activeTab: 'Teoricos',
        loading: false,
        search_query: ''
    },
    computed:
    {
        cursosFiltrados()
        {
            const query = (this.search_query || '').toLowerCase().trim();
            if(!query)
            {
                return this.cursosAMostrar;
            }
            return this.cursosAMostrar.filter(curso =>
            {
                const nombre = (curso.NOMBRE || '').toLowerCase();
                const descripcion = (curso.DESCRIPCION || '').toLowerCase();
                const categoria = (curso.CATEGORIA || '').toLowerCase();
                const autor = (curso.AUTOR || '').toLowerCase();
                return nombre.includes(query) || descripcion.includes(query) || categoria.includes(query) || autor.includes(query);
            });
        }
    },
    methods:
    {

        esFechaPasada(fecha) {
            if (!fecha) return false;
            const fechaCurso = new Date(fecha + "T23:59:59");
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);

            return fechaCurso < hoy;
        },

        normalizeApiArr(res) {
            const d = res && res.data;
            return Array.isArray(d) ? d : (Array.isArray(d?.data) ? d.data : []);
        },

        normalizeName(str) {
            return (str ?? '')
                .toString()
                .trim()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .replace(/\s+/g, '');
        },

        containsAnyNombre(nombre, terms) {
            const n = this.normalizeName(nombre);
            return terms.some(t => n.includes(this.normalizeName(t)));
        },

        esCursoTeoricoPregrabado(curso)
        {
            const categoria = (curso.CATEGORIA || '').toLowerCase().trim();
            const nombre = (curso.NOMBRE || '').toLowerCase().trim();
            const etiquetas = (curso.ETIQUETAS || '').toLowerCase().trim();
            const termsTeorico = ['teorico', 'teórico', 'teoricos', 'teóricos'];
            return termsTeorico.some(term => categoria.includes(term) || nombre.includes(term) || etiquetas.includes(term));
        },

        async cargarCursos()
        {
            this.loading = true;
            try
            {
                const respCursos = await axios.get(`${global_apiserver}/public/cursos/cursos/`);
                const todosCursos = respCursos.data?.data || respCursos.data || [];
                const cursosPracticosReales = [];
                todosCursos.forEach(curso =>
                {
                    curso.ES_DE_CURSOS = true;
                    if(this.esCursoTeoricoPregrabado(curso))
                    {
                        curso.ES_TEORICO_PREGRABADO = true;
                        this.cursosTeoricosPregrabados.push(curso);
                    }
                    else
                    {
                        cursosPracticosReales.push(curso);
                    }
                });
                this.cursosPracticos = cursosPracticosReales;
                this.cursos = this.cursosPracticos;
                const respTeoricos = await axios.get(`${global_apiserver}/public/webinars/cursos_by_categoria/?cat=2`);
                let teoricos = respTeoricos.data?.data || respTeoricos.data || [];
                teoricos.forEach(t => {
                t.ES_DE_WEBINARS = true;
                });
                teoricos = this.ordenarPorFechas(teoricos);

                teoricos = this.ordenarPorFechas(teoricos);

                // Consulta lss 3 categorias y los nulos
                const [r1, r2, r3, rNull] = await Promise.all([
                axios.get(`${global_apiserver}/public/webinars/cursos_by_categoria/?cat=1`).catch(e => ({ data: [] })),
                axios.get(`${global_apiserver}/public/webinars/cursos_by_categoria/?cat=2`).catch(e => ({ data: [] })),
                axios.get(`${global_apiserver}/public/webinars/cursos_by_categoria/?cat=5`).catch(e => ({ data: [] })),
                // nulo
                axios.get(`${global_apiserver}/public/webinars/cursos_by_categoria/`).catch(e => ({ data: [] }))
                ]);
                const a1 = r1.data?.data || r1.data || [];
                const a2 = r2.data?.data || r2.data || [];
                const a3 = r3.data?.data || r3.data || [];
                const aN = rNull.data?.data || rNull.data || [];


                // Dedup por ID
                const allWebinars = [...a1, ...a2, ...a3, ...aN];
                const dedup = new Map();
                allWebinars.forEach(w => {
                const key = String(w?.ID ?? '');
                if (key && !dedup.has(key)) dedup.set(key, w);
                });
                const webinars = Array.from(dedup.values());

                webinars.forEach(w => {
                w.ES_DE_WEBINARS = true;
                });

                const termsMaster  = ['masterclass', 'masterclasses'];
                const masterclass = [];

                webinars.forEach(w => {
                const nombre = w?.NOMBRE || '';
                if 
                (this.containsAnyNombre(nombre, termsMaster)) {
                    masterclass.push(w);
                }
                });

                this.masterclass = this.ordenarPorFechas(masterclass);

                const mmIds = new Set([...this.masterclass].map(x => String(x.ID)));
                this.filtro = teoricos.filter(t => !mmIds.has(String(t.ID)));

                this.filtro = this.ordenarPorFechas([...this.filtro, ...this.masterclass]);

                const todosTeoricos = [...this.filtro.filter(curso => this.tieneFechasDisponibles(curso)), ...this.cursosTeoricosPregrabados];
                this.cursosAMostrar = this.ordenarTeoricosConPregrabadosPrimero(todosTeoricos);
                    }
                    catch (error)
                    {
                        console.error('Error cargando cursos:', error);
                        this.cursosAMostrar = [
                        {
                            NOMBRE: "Error cargando cursos",
                            DESCRIPCION: "Por favor, intenta de nuevo más tarde"
                        }];
                    }
                    finally
                    {
                        this.loading = false;
                    }
        },

        ordenarPorFechas(cursos)
        {
            return cursos.sort((a, b) =>
            {
                const aTieneFecha = this.tieneFechasDisponibles(a);
                const bTieneFecha = this.tieneFechasDisponibles(b);
                if(aTieneFecha === bTieneFecha)
                {
                    return 0;
                }
                if(aTieneFecha && !bTieneFecha)
                {
                    return -1;
                }
                return 1;
            });
        },

        ordenarTeoricosConPregrabadosPrimero(cursos)
        {
            return [...cursos].sort((a, b) =>
            {
                const aEsPregrabado = a.ES_DE_CURSOS || a.ES_TEORICO_PREGRABADO;
                const bEsPregrabado = b.ES_DE_CURSOS || b.ES_TEORICO_PREGRABADO;
                if(aEsPregrabado === bEsPregrabado)
                {
                    return 0;
                }
                if(aEsPregrabado && !bEsPregrabado)
                {
                    return -1;
                }
                return 1;
            });
        },

        switchTab(event, tabName)
        {
            this.activeTab = tabName;
            switch(tabName)
            {
                case 'Teoricos':
                    const todosTeoricos = [...this.filtro.filter(curso => this.tieneFechasDisponibles(curso)), ...this.cursosTeoricosPregrabados];
                    this.cursosAMostrar = this.ordenarTeoricosConPregrabadosPrimero(todosTeoricos);
                    break;
                case 'Practicos':
                    this.cursosAMostrar = this.cursosPracticos;
                    break;
                default:
                    console.warn("Tab no reconocido:", tabName);
            }
            if(this.cursosAMostrar.length === 0)
            {
                this.cursosAMostrar = [
                {
                    NOMBRE: "No hay cursos disponibles",
                    DESCRIPCION: ""
                }];
            }
        },

        formatearFecha(fecha, hora)
        {
            if(!fecha) return 'Sin fechas disponibles';
            let fechaObj;
            if(typeof fecha === 'string')
            {
                if(/^\d{4}-\d{2}-\d{2}$/.test(fecha))
                {
                    const [año, mes, dia] = fecha.split('-');
                    if(hora && typeof hora === 'string')
                    {
                        const partesHora = hora.split(':');
                        const horas = parseInt(partesHora[0]) || 0;
                        const minutos = parseInt(partesHora[1]) || 0;
                        const segundos = parseInt(partesHora[2]) || 0;
                        fechaObj = new Date(parseInt(año), parseInt(mes) - 1, parseInt(dia), horas, minutos, segundos);
                    }
                    else
                    {
                        fechaObj = new Date(parseInt(año), parseInt(mes) - 1, parseInt(dia));
                    }
                }
                else if(fecha.includes('T'))
                {
                    fechaObj = new Date(fecha + ' ' + (hora || '00:00:00'));
                }
                else
                {
                    const temp_date = new Date(fecha + ' ' + (hora || '00:00:00'));
                    if(!isNaN(temp_date.getTime()))
                    {
                        fechaObj = new Date(temp_date.getFullYear(), temp_date.getMonth(), temp_date.getDate(), temp_date.getHours(), temp_date.getMinutes(), temp_date.getSeconds());
                    }
                    else
                    {
                        fechaObj = temp_date;
                    }
                }
            }
            else
            {
                fechaObj = new Date(fecha);
            }
            const opciones = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'America/Mexico_City'
            };
            return fechaObj.toLocaleDateString('es-ES', opciones);
        },

        formatearFechaLarga(fecha)
        {
            if(!fecha) return 'Sin fecha disponible';
            let fechaObj;
            if(typeof fecha === 'string')
            {
                if(/^\d{4}-\d{2}-\d{2}$/.test(fecha))
                {
                    const [año, mes, dia] = fecha.split('-');
                    fechaObj = new Date(parseInt(año), parseInt(mes) - 1, parseInt(dia));
                }
                else if(fecha.includes('T'))
                {
                    fechaObj = new Date(fecha);
                }
                else
                {
                    const temp_date = new Date(fecha);
                    if(!isNaN(temp_date.getTime()))
                    {
                        fechaObj = new Date(temp_date.getFullYear(), temp_date.getMonth(), temp_date.getDate());
                    }
                    else
                    {
                        fechaObj = temp_date;
                    }
                }
            }
            else
            {
                fechaObj = new Date(fecha);
            }
            const opciones = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                timeZone: 'America/Mexico_City'
            };
            return fechaObj.toLocaleDateString('es-ES', opciones);
        },

        tieneFechasDisponibles(curso)
        {
            return curso.PROXIMA_FECHA !== null;
        },

        esCursoPractico(curso)
        {
            return !curso.hasOwnProperty('PROXIMA_FECHA');
        },

        obtenerPrecio(curso)
        {
            if(this.esCursoPractico(curso))
            {
                return curso.COSTO && curso.COSTO !== "0.00" ? ('$' + this.formatPrice(curso.COSTO) + ' MXN') : 'Gratis';
            }
            if(this.tieneFechasDisponibles(curso))
            {
                return curso.COSTO && curso.COSTO !== "0.00" ? ('$' + this.formatPrice(curso.COSTO) + ' MXN') : 'Gratis';
            }
            else
            {
                if(curso.PRECIO_NO_DISPONIBLE)
                {
                    return 'Precio no disponible';
                }
                else if(curso.COSTO && curso.COSTO !== "0.00")
                {
                    return '$' + this.formatPrice(curso.COSTO) + ' MXN';
                }
                else
                {
                    return 'Gratis';
                }
            }
        },

        formatPrice(price)
        {
            if(!price) return '0.00';
            return parseFloat(price).toLocaleString('en-US',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        mostrar_descuento(curso)
        {
            const porcentaje = parseFloat(curso.PORCENTAJE_DESCUENTO || '0');
            const precio_original = parseFloat(curso.PRECIO_ORIGINAL || '0');
            const costo = parseFloat(curso.COSTO || '0');
            return porcentaje > 0 && precio_original > 0 && precio_original > costo;
        },

        format_discount(valor)
        {
            return `${parseFloat(valor || '0').toFixed(0)}%`;
        },

        format_currency(valor)
        {
            const cantidad = parseFloat(valor || '0');
            if(isNaN(cantidad) || cantidad <= 0)
            {
                return 'Gratis';
            }
            return `$${this.formatPrice(cantidad)} MXN`;
        },

        texto_boton_curso(curso)
        {
            const cantidad = parseFloat(curso.COSTO || '0');
            if(isNaN(cantidad) || cantidad <= 0)
            {
                return 'Inscribirse gratis';
            }
            return `$${this.formatPrice(cantidad)} MXN`;
        },
        es_curso_gratuito(curso)
        {
            const cantidad = parseFloat(curso.COSTO || '0');
            return isNaN(cantidad) || cantidad <= 0;
        },
        get_link_curso(curso)
        {
            if(curso.ES_TEORICO_PREGRABADO)
            {
                return `curso-linea?permalink=${curso.PERMALINK}`;
            }
            if(this.activeTab === 'Practicos')
            {
                return `curso-linea?permalink=${curso.PERMALINK}`;
            }
            if(curso.ES_DE_WEBINARS && this.es_curso_gratuito(curso))
            {
                return `curso-gratuito?permalink=${curso.PERMALINK}`;
            }
            return `curso?permalink=${curso.PERMALINK}`;
        },

        ir_a_curso(curso)
        {
            const url = this.get_link_curso(curso);
            if(url)
            {
                window.location = url;
            }
        },

        obtener_etiqueta_curso(curso)
        {
            if(curso.ES_DE_CURSOS)
            {
                return 'Pregrabado';
            }
            if(curso.ES_DE_WEBINARS)
            {
                return 'En vivo';
            }
            return curso.CATEGORIA || '';
        },

        obtener_clase_badge(curso)
        {
            if(curso.ES_DE_CURSOS)
            {
                return 'badge-pregrabado';
            }
            if(curso.ES_DE_WEBINARS)
            {
                return 'badge-en-vivo';
            }
            return '';
        },

        manejar_error_imagen(event)
        {
            event.target.src = 'assets/images/courses/courses-1.jpg';
        }
    },

    mounted()
    {
        this.cargarCursos();
    }
});