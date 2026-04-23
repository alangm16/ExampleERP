axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


window.abrir_modal_nuevo_usuario = function ()
{
    if(window.app_modal_nuevo_usuario && typeof window.app_modal_nuevo_usuario.abrir_modal === 'function')
    {
        window.app_modal_nuevo_usuario.abrir_modal();
    }
    else
    {
        toastr.warning('No se pudo abrir el modal de nuevo usuario.', 'Atención');
    }
};

var appSearch = new Vue({
  el: '#vue-search',
  data: {
    busqueda: '',
    total_de_resultados: 0,
    id_rol: null,
    estado: null,
    incluir_archivados: false,
    roles: [],
    CONFIG: {},
    _buscar_debounced: null,
  },

  mounted()
  {
    this._buscar_debounced = this.debounce(this.ejecutar_busqueda, 250);
    this.cargar_roles().then(() => this._buscar_debounced());
  },

  watch:
  {
    busqueda() { this._buscar_debounced(); },
    incluir_archivados() { this.cargar_roles().then(() => this._buscar_debounced()); }
  },

  methods:
  {
    debounce(fn, t = 250)
    {
      let h; return (...a) => { clearTimeout(h); h = setTimeout(() => fn.apply(this, a), t); };
    },

    async cargar_roles() {

      let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/roles/listar/?incluir_archivados=${this.incluir_archivados ? 1 : 0}&busqueda=`);
      if(!response?.data || response.data.response !== 'success')
      {
        toastr.error((response?.data?.message) || 'No se pudieron cargar los roles', 'Error');
        this.roles = [];
        return;
      }
      this.roles = response.data.data || [];

    },

    on_filtro_change(key, ev)
    {
      const val = ev?.target?.value ?? null;
      this[key] = val === '' ? null : val;
      this.ejecutar_busqueda(true);
    },

    abrir_modal_vista_inicio_instancia()
    {
        if(window.app_modal_vista_inicio_instancia && typeof window.app_modal_vista_inicio_instancia.abrir_modal === 'function')
        {
            window.app_modal_vista_inicio_instancia.abrir_modal();
        }
        else
        {
            toastr.warning('No se pudo abrir el modal de vista de inicio de instancia.', 'Atención');
        }
    },

    async limpiar_filtros()
    {
      this.busqueda = '';
      this.id_rol = null;
      this.estado = null;
      await app.cargar_usuarios(null, null);
      this._buscar_debounced();
    },

    mostrar_rol(u)
    {
      return String(u?.ROL_NOMBRE || '').trim() || '~';
    },

    async ejecutar_busqueda(force_server = false)
    {
      if (!window.app || typeof app.set_filtros !== 'function') return;

      const to_int_or_null = (v) =>
      {
        if (v === null || v === '' || v === undefined) return null;
        const n = parseInt(v, 10);
        return Number.isFinite(n) ? n : null;
      }

      const id_rol_int = to_int_or_null(this.id_rol);
      const estado_int = to_int_or_null(this.estado);

      let rol_nombre = null;
      if(id_rol_int !== null)
      {
        const found = (this.roles || []).find(r => String(r.ID) === String(this.id_rol));
        rol_nombre = found ? String(found.NOMBRE || '').trim() : null;
      }

      const filtros =
      {
        busqueda: this.busqueda || null,
        id_rol: id_rol_int,
        rol_nombre: rol_nombre || null,
        estado: estado_int
      };

      const dataset_desalineado =
        (id_rol_int ?? null) !== (app.last_loaded_id_rol ?? null) ||
        (estado_int ?? null) !== (app.last_loaded_estado ?? null);

      if(force_server || dataset_desalineado)
        await app.cargar_usuarios(id_rol_int, estado_int);

      app.set_filtros(filtros);
      this.actualizar_total(app.filtered.length);
    },

    actualizar_total(total)
    {
      this.total_de_resultados = Number(total) || 0;
      const el = document.getElementById('kt_subheader_total');
      if (el) el.textContent = `${this.total_de_resultados} resultados`;
    }
  }
});

var app = new Vue(
{
    el: '#vue-content',

    data:
    {
        cargando: false,
        usuarios_all: [],
        search: '',
        page: 1,
        per_page: 10,
        last_loaded_id_rol: null,
        last_loaded_estado: null,
        filtros: { busqueda: null, id_rol: null, estado: null, rol_nombre: null },
        _req_token: 0,
        _req_aplicado: 0
    },

    computed:
    {
        filtered()
        {
            const q = (this.filtros.busqueda ?? this.search ?? '').toLowerCase().trim();

            const out = this.usuarios_all.filter(u =>
            {
                // Texto
                if(q)
                {
                    const ok = String(u.NOMBRE || '').toLowerCase().includes(q) ||
                               String(u.USUARIO || '').toLowerCase().includes(q) ||
                               String(u.EMAIL || '').toLowerCase().includes(q) ||
                               String(u.ROL_NOMBRE || '').toLowerCase().includes(q);
                    if(!ok) return false;
                }

                // Rol
                if(this.filtros.id_rol !== null)
                {
                    const f_id_rol = parseInt(this.filtros.id_rol, 10);
                    const has_valid_filter = Number.isFinite(f_id_rol);

                    const u_has_id = (u.ID_ROL !== undefined && u.ID_ROL !== null && u.ID_ROL !== '');
                    const u_id_rol = u_has_id ? parseInt(u.ID_ROL, 10) : null;
                    const u_valid = Number.isFinite(u_id_rol);

                    if(has_valid_filter && u_valid)
                    {
                        if(u_id_rol !== f_id_rol) return false;
                    }
                    else
                    {
                        const f_rol_nombre = String(this.filtros.rol_nombre || '').toLowerCase().trim();
                        const u_rol_nombre = String(u.ROL_NOMBRE || '').toLowerCase().trim();
                        if(!f_rol_nombre || f_rol_nombre !== u_rol_nombre) return false;
                    }
                }

                // Estado
                if(this.filtros.estado !== null)
                {
                    if(parseInt(u.ACTIVO || 0, 10) !== parseInt(this.filtros.estado, 10)) return false;
                }

                return true;
            });

            return out;
        },

        total_pages()
        {
            return Math.max(1, Math.ceil(this.filtered.length / this.per_page));
        },

        page_items()
        {
            const start = (this.page - 1) * this.per_page;
            return this.filtered.slice(start, start + this.per_page);
        }
    },

    watch:
    {
        search()
        {
            this.page = 1;
        },
        per_page()
        {
            this.page = 1;
        },
        filtros:
        {
            deep: true,
            handler()
            {
                this.page = 1;
            }
        }
    },

    mounted()
    {
        this.cargar_usuarios();

        // Buscador con debounce
        const buscador = document.getElementById('buscar-usuarios');
        if(buscador)
        {
            const debounce = (fn, t = 250) =>
            {
                let h;
                return (...a) =>
                {
                    clearTimeout(h);
                    h = setTimeout(() => fn(...a), t);
                };
            };
            buscador.addEventListener('input', debounce(e =>
            {
                this.search = e.target.value;
            }, 250));
        }

        // Evento externo: rol asignado
        document.addEventListener('rol-asignado', e =>
        {
            const { id_usuario, rol_nombre } = e.detail || {};
            this.aplicar_rol_local(id_usuario, rol_nombre);
        });

        $('[data-toggle="tooltip"]').tooltip();
    },

    methods:
    {
        set_filtros(f)
        {
            this.filtros = Object.assign({}, this.filtros, f || {});
            this.search  = this.filtros.busqueda || '';
            this.page    = 1;

            this.$nextTick(() =>
            {
                const total = this.filtered.length;
                if(window.appSearch && typeof appSearch.actualizar_total === 'function')
                    appSearch.actualizar_total(total);
            });
        },

        estado_label_class(u)
        {
            const activo = parseInt(u?.ACTIVO ?? 0, 10) === 1;
            return [
                'label',
                'label-inline',
                activo ? 'label-light-success' : 'label-light-danger'
            ];
        },

        cargar_usuarios: async function(id_rol = null, estado = null)
        {
            this.cargando = true;
            const token = ++this._req_token;

            const query = [];
            if(id_rol !== null && Number.isFinite(parseInt(id_rol, 10))) query.push(`id_rol=${parseInt(id_rol, 10)}`);
            if(estado !== null && Number.isFinite(parseInt(estado, 10))) query.push(`estado=${parseInt(estado, 10)}`);
            const qs = query.length ? '?' + query.join('&') : '';

            let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/usuarios/byinstancia/conrol/${qs}`);

            if(token < this._req_aplicado) return;

            if(response?.data?.response === 'success')
            {
                this.usuarios_all = Array.isArray(response.data.data) ? response.data.data : [];
                this.last_loaded_id_rol = id_rol ?? null;
                this.last_loaded_estado = estado ?? null;
                this.page = 1;

                this.$nextTick(() =>
                {
                    const el = document.getElementById('kt_subheader_total');
                    if(el) el.textContent = `${this.filtered.length} resultados`;
                    if(window.appSearch) appSearch.actualizar_total(this.filtered.length);
                });
            }
            else
            {
                toastr.error(response?.data?.message || 'Inténtalo de nuevo.', response?.data?.title || 'No fue posible obtener usuarios');
                this.usuarios_all = [];
                this.last_loaded_id_rol = null;
                this.last_loaded_estado = null;
                if(window.appSearch) appSearch.actualizar_total(0);
            }

            this._req_aplicado = token;
            this.cargando = false;
        },

        mostrar_rol(u)
        {
            return (u && u.ROL_NOMBRE && String(u.ROL_NOMBRE).trim()) ? u.ROL_NOMBRE : '~';
        },

        editar_rol_usuario(id_usuario, nombre = '')
        {
            if(window.app_modal_roles && typeof window.app_modal_roles.abrir_modal === 'function')
            {
                window.app_modal_roles.abrir_modal(id_usuario, nombre);
            }
            else
            {
                toastr.warning('No se pudo abrir el modal de roles.', 'Atención');
            }
        },

        on_change_per_page(e)
        {
            this.per_page = parseInt(e.target.value || '10', 10);
        },

        set_page(n)
        {
            this.page = Math.min(Math.max(1, n), this.total_pages);
        },

        next_page()
        {
            if(this.page < this.total_pages) this.page++;
        },

        prev_page()
        {
            if(this.page > 1) this.page--;
        },

        aplicar_rol_local(id_usuario, rol_nombre)
        {
            if(!id_usuario) return;
            const idx = this.usuarios_all.findIndex(x => Number(x.ID_USUARIO) === Number(id_usuario));
            if(idx >= 0)
            {
                const valor = (rol_nombre && String(rol_nombre).trim()) ? String(rol_nombre).trim() : null;
                this.$set(this.usuarios_all[idx], 'ROL_NOMBRE', valor);
                if(window.appSearch) appSearch.actualizar_total(this.filtered.length);
            }
        },
        accion_activar_label(u)
        {
          const activo = parseInt(u?.ACTIVO ?? 0, 10) === 1;
          return activo ? 'Desactivar' : 'Activar';
        },

        abrir_modal_nuevo_usuario ()
        {
            if(window.app_modal_nuevo_usuario && typeof window.app_modal_nuevo_usuario.abrir_modal === 'function')
            {
                window.app_modal_nuevo_usuario.abrir_modal();
            }
            else
            {
                toastr.warning('No se pudo abrir el modal de nuevo usuario.', 'Atención');
            }
        },
        async toggle_archivar_activar_usuario(id_usuario)
        {
          if(!id_usuario) return;

          const idx = this.usuarios_all.findIndex(x => Number(x.ID_USUARIO) === Number(id_usuario));
          if(idx < 0)
          {
            toastr.error('Usuario no encontrado en el listado.', 'Atención');
            return;
          }
          const u = this.usuarios_all[idx];
          const activo = parseInt(u?.ACTIVO ?? 0, 10) === 1;

          // Confirmación
          const title = activo ? '¿Desactivar usuario?' : '¿Activar usuario?';
          const html = activo
            ? `Vas a <b>desactivar</b> al usuario <b>${String(u.NOMBRE || '').trim() || ('ID ' + id_usuario)}</b>.`
            : `Vas a <b>activar</b> al usuario <b>${String(u.NOMBRE || '').trim() || ('ID ' + id_usuario)}</b>.`;

          const confirm = await Swal.fire({
            title,
            html,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            focusCancel: true
          });
          if(!confirm.isConfirmed) return;

          if(typeof bloquear_elemento === 'function') bloquear_elemento('body', '#000000', 0.2, null, activo ? 'Desactivando...' : 'Activando...');

          let response = await axios.put(`${GLOBAL_APISERVER}/private/administrador/usuarios/archivar-activar/?id=${id_usuario}`, {});

          if(typeof desbloquear_elemento === 'function') desbloquear_elemento('body');

          if(response?.data?.response === 'success')
          {
            const nuevo_activo = activo ? 0 : 1;
            this.$set(this.usuarios_all[idx], 'ACTIVO', nuevo_activo);

            toastr.success(response.data.message || (nuevo_activo ? 'Usuario activado.' : 'Usuario desactivado.'), response.data.title || 'Operación exitosa');

            if (window.appSearch) appSearch.actualizar_total(this.filtered.length);

            return;
          }

          await Swal.fire(response?.data?.title || 'No se pudo completar la operación', response?.data?.message || 'Inténtalo nuevamente.', 'error');
        },

        editar_usuario(id_usuario) {
            const id = Number(id_usuario);
            if(!id || id <= 0)
            {
            toastr.warning('ID de usuario inválido.', 'Atención');
            return;
            }

            const u = (this.usuarios_all || []).find(x => Number(x.ID_USUARIO) === id);

            if (!u)
            {
            toastr.warning('No se encontró el usuario en la lista.', 'Atención');
            return;
            }

            // Abre el modal con datos precargados
            if(window.app_modal_editar_usuario && typeof window.app_modal_editar_usuario.abrir_modal === 'function')
            {
            window.app_modal_editar_usuario.abrir_modal(
                u.ID_USUARIO,
                (u.NOMBRE   ?? ''),
                (u.USUARIO  ?? ''),
                (u.EMAIL    ?? ''),
                (u.NOTAS    ?? ''),
                (u.TELEFONO ?? '')
            );
            }
            else
            {
            toastr.warning('No se pudo abrir el modal de edición.', 'Atención');
            }
        },

        cambiar_password_usuario(id_usuario) {
            const id = Number(id_usuario);
            if(!id || id <= 0)
            {
                toastr.warning('ID de usuario inválido.', 'Atención');
                return;
            }

            const u = (this.usuarios_all || []).find(x => Number(x.ID_USUARIO) === id);
            if (!u)
            {
                toastr.warning('No se encontró el usuario en la lista.', 'Atención');
                return;
            }

            // Abre el modal de cambio de contraseña
            if(window.app_modal_cambiar_password && typeof window.app_modal_cambiar_password.abrir_modal_password === 'function')
            {
                window.app_modal_cambiar_password.abrir_modal_password(u.ID_USUARIO,(u.NOMBRE ?? ''));
            }
            else
            {
                toastr.warning('No se pudo abrir el modal de cambio de contraseña.', 'Atención');
            }
        },

        enviar_correo_recuperar_password(id_usuario)
        {
            const id = Number(id_usuario);
            if(!id || id <= 0)
            {
                toastr.warning('ID de usuario inválido.', 'Atención');
                return;
            }

            const u = (this.usuarios_all || []).find(x => Number(x.ID_USUARIO) === id);
            if(!u)
            {
                toastr.warning('No se encontró el usuario en la lista.', 'Atención');
                return;
            }

            if(!u.EMAIL || !u.EMAIL.includes('@'))
            {
                toastr.warning('El usuario no tiene un correo válido.', 'Atención');
                return;
            }

            Swal.fire({
                title: '¿Enviar correo de recuperación?',
                html: `Se enviará un correo de restablecimiento de contraseña a <b>${u.EMAIL}</b>.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, enviar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            }).then(async (result) =>
            {
                if(!result.isConfirmed) return;

                const tipo = 'clever';
                let response = await axios.get(`${GLOBAL_APISERVER}/public/usuarios/recuperapass/?email=${encodeURIComponent(u.EMAIL)}&tipo=${tipo}`);

                if(response?.data?.response === 'success')
                {
                    toastr.success(response.data.message || 'Correo enviado correctamente.', response.data.title || 'Éxito');
                }
                else
                {
                    const title = response?.data?.title || 'Error al enviar correo';
                    const msg   = response?.data?.message || 'Ocurrió un problema al enviar el correo.';
                    toastr.error(msg, title);
                }
            });
        },

        configurar_vista_inicio(id_usuario, nombre = '')
        {
            const id = Number(id_usuario);
            if(!id || id <= 0)
            {
                toastr.warning('ID de usuario inválido.', 'Atención');
                return;
            }

            const u = (this.usuarios_all || []).find(x => Number(x.ID_USUARIO) === id);
            if(!u)
            {
                toastr.warning('No se encontró el usuario en la lista.', 'Atención');
                return;
            }

            if(window.app_modal_vista_inicio && typeof window.app_modal_vista_inicio.abrir_modal === 'function')
            {
                window.app_modal_vista_inicio.abrir_modal(u.ID_USUARIO, u.NOMBRE || nombre);
            }
            else
            {
                toastr.warning('No se pudo abrir el modal de vista de inicio.', 'Atención');
            }
        },

        editar_permisos_manuales(id_usuario, nombre = '')
        {
            const id = Number(id_usuario);
            if(!id || id <= 0)
            {
                toastr.warning('ID de usuario inválido.', 'Atención');
                return;
            }

            const u = (this.usuarios_all || []).find(x => Number(x.ID_USUARIO) === id);
            if(!u)
            {
                toastr.warning('No se encontró el usuario en la lista.', 'Atención');
                return;
            }

            if(window.app_modal_editar_permisos && typeof window.app_modal_editar_permisos.abrir_modal === 'function')
            {
                window.app_modal_editar_permisos.abrir_modal(u.ID_USUARIO, u.NOMBRE || nombre);
            }
            else
            {
                toastr.warning('No se pudo abrir el modal de permisos.', 'Atención');
            }
        }
    }
});

var app_modal_nuevo_usuario = new Vue(
{
    el: '#modal-nuevo-usuario-app',

    data:
    {
        cargando: false,
        mostrar_password: false,
        form: { nombre: '', usuario: '', email: '', password: '' }
    },

    methods:
    {
        abrir_modal()
        {
            this.reset_form();
            $('#modal-nuevo-usuario').modal('show');
        },

        reset_form()
        {
            this.cargando = false;
            this.mostrar_password = false;
            this.form = { nombre: '', usuario: '', email: '', password: '' };
        },

        _norm(t)
        {
            return (typeof t === 'string') ? t.replace(/\s+/g, ' ').trim() : '';
        },

        on_nombre_blur()
        {
            this.form.nombre = this._norm(this.form.nombre);
        },

        on_usuario_blur()
        {
            this.form.usuario = this._norm(this.form.usuario);
        },

        on_email_blur()
        {
            this.form.email = this._norm(this.form.email);
        },

        _validar_form()
        {
            const nombre   = this._norm(this.form.nombre);
            const usuario  = this._norm(this.form.usuario);
            const email    = this._norm(this.form.email);
            const password = String(this.form.password || '');

            if(!nombre) return { ok: false, title: 'Validación', message: "El campo 'nombre' es requerido." };
            if(!email) return { ok: false, title: 'Validación', message: "El campo 'email' es requerido." };
            if(!usuario) return { ok: false, title: 'Validación', message: "El campo 'usuario' es requerido." };
            if(!password) return { ok: false, title: 'Validación', message: "El campo 'password' es requerido." };

            if(nombre.length > 120) return { ok: false, title: 'Validación', message: "'nombre' supera 120 caracteres." };
            if(usuario.length > 100) return { ok: false, title: 'Validación', message: "'usuario' supera 100 caracteres." };
            if(email.length > 150) return { ok: false, title: 'Validación', message: "'email' supera 150 caracteres." };

            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!re.test(email)) return { ok: false, title: 'Validación', message: "'email' no tiene un formato válido." };

            if(password.length < 6) return { ok: false, title: 'Validación', message: "'password' debe tener al menos 6 caracteres." };

            return { ok: true };
        },

        guardar_usuario: async function()
        {
            const v = this._validar_form();
            if(!v.ok)
            {
                await Swal.fire({ icon: 'warning', title: v.title || 'Validación', text: v.message || 'Revisa la información.', confirmButtonText: 'Entendido' });
                return;
            }

            Swal.fire({
                title: 'Creando usuario...',
                html: 'Por favor espera un momento.',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            this.cargando = true;

            let response = await axios.post(`${GLOBAL_APISERVER}/private/administrador/usuarios/insertar/`, {
                nombre:   this._norm(this.form.nombre),
                usuario:  this._norm(this.form.usuario),
                email:    this._norm(this.form.email),
                password: String(this.form.password)
            });

            this.cargando = false;
            Swal.close();

            if(response?.data?.response === 'success')
            {
                toastr.success(response.data?.message || 'Usuario creado correctamente.', response.data?.title || 'Listo');
                $('#modal-nuevo-usuario').modal('hide');
                window.location.reload();
                return;
            }

            await Swal.fire({
                icon: 'error',
                title: response?.data?.title || 'No se pudo crear el usuario',
                text:  response?.data?.message || 'Ocurrió un problema al guardar la información.',
                confirmButtonText: 'Entendido'
            });
        }
    }
});

var app_modal_roles = new Vue(
{
    el: '#modal_roles_app',
    data:
    {
        cargando: false,
        asignando_id: null,
        usuario_id: null,
        usuario_nombre: '',
        busqueda: '',
        roles: [],
        expanded_map: {},
        selected_idx: null
    },
    computed:
    {
        roles_filtrados()
        {
            if(!this.busqueda) return this.roles;
            const ql = this.busqueda.toLowerCase();
            return (this.roles || []).filter(r => (r?.ROL?.NOMBRE || '').toLowerCase().includes(ql) || (r?.ROL?.DESCRIPCION || '').toLowerCase().includes(ql));
        },
        selected_rol_id()
        {
            if(this.selected_idx === null) return null;
            return this.roles_filtrados?.[this.selected_idx]?.ROL?.ID || null;
        }
    },
    methods:
    {
        get_rol_by_id(id)
        {
            const en_filtrados = (this.roles_filtrados || []).find(r => r?.ROL?.ID === id);
            if(en_filtrados) return en_filtrados;
            return (this.roles || []).find(r => r?.ROL?.ID === id) || null;
        },

        abrir_modal(id_usuario, nombre = '')
        {
            this.usuario_id = id_usuario;
            this.usuario_nombre = nombre;
            this.busqueda = '';
            this.roles = [];
            this.expanded_map = {};
            this.selected_idx = null;
            this.cargar_roles();
            $('#modal_asignar_rol').modal('show');
        },

        cargar_roles: async function()
        {
            this.cargando = true;
            const r = await axios.get(`${GLOBAL_APISERVER}/private/administrador/roles/vistas/checked/byinstancia/all/?incluir_archivadas=0`);
            if(r?.data?.response === 'success')
            {
                this.roles = r.data.data || [];
                this.expanded_map = {};
                this.selected_idx = null;
            }
            else
            {
                toastr.error(r?.data?.message || 'No se pudo obtener la lista de roles', r?.data?.title || 'Error');
            }
            this.cargando = false;
        },

        seleccionar_rol(idx)
        {
            if(this.selected_idx === idx)
            {
                this.selected_idx = null;
                this.$delete(this.expanded_map, idx);
                return;
            }
            this.selected_idx = idx;
            this.$set(this.expanded_map, idx, true);
        },

        _get_vistas_ids_de_rol(id_rol)
        {
            const item = (this.roles || []).find(x => x?.ROL?.ID === id_rol);
            if(!item) return [];
            const ids = [];
            (item.MODULOS || []).forEach(m => (m.VISTAS || []).forEach(v => ids.push(parseInt(v.ID, 10))));
            return ids;
        },

        _sincronizar_permisos_de_rol: async function(id_rol)
        {
            const vistas = this._get_vistas_ids_de_rol(id_rol);
            const res = await axios.post(`${GLOBAL_APISERVER}/private/administrador/roles/guardar_plantilla/`, { id_rol: id_rol, vistas: vistas, archivar_previos: 0 });
            return res?.data || null;
        },

        asignar_rol: async function(id_rol)
        {
            if(!this.usuario_id || !id_rol) return;

            const rol_obj   = this.get_rol_by_id(id_rol);
            const rol_name  = rol_obj?.ROL?.NOMBRE || ('ID ' + id_rol);
            const user_name = this.usuario_nombre || ('ID ' + this.usuario_id);

            const confirm = await Swal.fire({
                title: '¿Actualizar rol?',
                html: `Vas a asignar/actualizar el rol <b>${rol_name}</b> al usuario <b>${user_name}</b>.<br><b>Esta acción re-aplicará los permisos del usuario.</b>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!confirm.isConfirmed) return;

            this.asignando_id = id_rol;

            if(typeof bloquear_elemento === 'function')
            {
                bloquear_elemento('body', '#000000', 0.2, null, 'Aplicando cambios...');
            }

            const res = await axios.post(`${GLOBAL_APISERVER}/private/administrador/usuarios_roles/asignar/`, { id_usuario: this.usuario_id, id_rol: id_rol }).catch(err => ({
                data: {
                    response: 'error',
                    title: 'Error de red',
                    message: err?.message || 'No se pudo completar la operación.'
                }
            }));

            const data = res?.data || {};

            this.asignando_id = null;
            if(typeof desbloquear_elemento === 'function')
            {
                desbloquear_elemento('body');
            }

            if(data.response === 'success')
            {
                toastr.success(data.message || 'Rol asignado y permisos aplicados.', data.title || 'Operación exitosa');
                if(window.$) { $('#modal_asignar_rol').modal('hide'); }
                setTimeout(() => { window.location.reload(); }, 600);
                return;
            }

            await Swal.fire(data.title || 'No se pudo asignar el rol', data.message || 'Inténtalo nuevamente.', 'error');
        }
    }
});

window.app_modal_editar_usuario = new Vue(
{
    el: '#modal-editar-usuario-app',

    data:
    {
        cargando: false,
        id_usuario: null,
        form: { nombre: '', usuario: '', email: '', notas: '', telefono: '' }
    },

    methods:
    {
        abrir_modal(id_usuario, nombre, usuario, email, notas, telefono)
        {
            const id_num = Number(id_usuario);
            this.id_usuario = (isNaN(id_num) || id_num <= 0) ? null : id_num;

            this.form = {
                nombre: (nombre   ?? ''),
                usuario: (usuario  ?? ''),
                email: (email    ?? ''),
                notas: (notas    ?? ''),
                telefono: (telefono ?? '')
            };

            this.$nextTick(() => { $('#modal-editar-usuario').modal('show'); });
        },

        _norm(t)
        {
            return (typeof t === 'string') ? t.replace(/\s+/g,' ').trim() : '';
        },

        on_nombre_blur()
        {
            this.form.nombre = this._norm(this.form.nombre);
        },

        on_usuario_blur()
        {
            this.form.usuario = this._norm(this.form.usuario);
        },

        on_email_blur()
        {
            this.form.email = this._norm(this.form.email);
        },

        on_notas_blur()
        {
            this.form.notas = (typeof this.form.notas === 'string') ? this.form.notas.replace(/\s+/g,' ').trim() : '';
        },

        on_telefono_blur()
        {
            this.form.telefono = this._norm(this.form.telefono);
        },

        _validar_form()
        {
            const id_num = Number(this.id_usuario || 0);
            const nombre = this._norm(this.form.nombre);
            const usuario = this._norm(this.form.usuario);
            const email = this._norm(this.form.email);
            const notas = this.form.notas ?? '';
            const telefono = this._norm(this.form.telefono);

            if(!id_num) return { ok: false, title: 'Validación', message: 'ID de usuario inválido.' };
            if(!nombre) return { ok: false, title: 'Validación', message: "El campo 'nombre' es requerido." };
            if(!email) return { ok: false, title: 'Validación', message: "El campo 'email' es requerido." };

            if(nombre.length > 120) return { ok: false, title: 'Validación', message: "'nombre' supera 120 caracteres." };
            if(usuario && usuario.length > 100) return { ok: false, title: 'Validación', message: "'usuario' supera 100 caracteres." };
            if(email.length > 150) return { ok: false, title: 'Validación', message: "'email' supera 150 caracteres." };

            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!re.test(email)) return { ok: false, title: 'Validación', message: "'email' no tiene un formato válido." };

            if(notas && notas.length > 255) return { ok: false, title: 'Validación', message: "'notas' supera 255 caracteres." };

            if(telefono)
            {
                if(telefono.length > 30) return { ok: false, title: 'Validación', message: "'telefono' supera 30 caracteres." };
                if(!/^[0-9+\-\s().]+$/.test(telefono))
                {
                    return { ok: false, title: 'Validación', message: "'telefono' contiene caracteres inválidos." };
                }
            }

            return { ok: true };
        },

        guardar_cambios: async function()
        {
            const v = this._validar_form();
            if(!v.ok)
            {
                await Swal.fire({ icon: 'warning', title: v.title || 'Validación', text: v.message || 'Revisa la información.', confirmButtonText: 'Entendido' });
                return;
            }

            this.cargando = true;

            let response = await axios.put(`${GLOBAL_APISERVER}/private/administrador/usuarios/actualizar/`, {
                id_usuario: this.id_usuario,
                nombre:     this._norm(this.form.nombre),
                usuario:    this._norm(this.form.usuario),
                email:      this._norm(this.form.email),
                telefono:   this._norm(this.form.telefono),
                notas:      (this.form.notas ?? '')
            });

            this.cargando = false;

            if(response?.data?.response === 'success')
            {
                toastr.success(response.data?.message || 'Usuario actualizado correctamente.', response.data?.title || 'Listo');
                $('#modal-editar-usuario').modal('hide');
                window.location.reload();
                return;
            }

            await Swal.fire({
                icon: 'error',
                title: response?.data?.title || 'No se pudo actualizar',
                text:  response?.data?.message || 'Ocurrió un problema al guardar la información.',
                confirmButtonText: 'Entendido'
            });
        }
    }
});

window.app_modal_cambiar_password = new Vue(
{
    el: '#modal-cambiar-password-app',

    data:
    {
        cargando: false,
        mostrar_password_cambiar: false,
        usuario_password: { ID_USUARIO: null, NOMBRE: '', NUEVA_PASSWORD: '', CONFIRMAR_PASSWORD: '' }
    },

    methods:
    {
        abrir_modal_password(id_usuario, nombre = '')
        {
            this.usuario_password = {
                ID_USUARIO: id_usuario || null,
                NOMBRE: (nombre ?? '').toString().trim(),
                NUEVA_PASSWORD: '',
                CONFIRMAR_PASSWORD: ''
            };
            this.mostrar_password_cambiar = false;
            this.cargando = false;
            this.$nextTick(() =>
            {
                const $modal = $('#modal_cambiar_password');
                if($modal.length) { $modal.modal('show'); }
            });
        },

        limpiar_formulario_password()
        {
            this.usuario_password.NUEVA_PASSWORD = '';
            this.usuario_password.CONFIRMAR_PASSWORD = '';
            this.mostrar_password_cambiar = false;
            this.cargando = false;
        },

        validar_formulario_password()
        {
            const p1 = (this.usuario_password.NUEVA_PASSWORD || '').trim();
            const p2 = (this.usuario_password.CONFIRMAR_PASSWORD || '').trim();
            return (this.usuario_password.ID_USUARIO > 0) && p1.length >= 6 && p1 === p2;
        },

        guardar_nueva_password: async function()
        {
            if(!this.validar_formulario_password())
            {
                toastr.warning('Completa los campos y asegúrate de que las contraseñas coinciden.', 'Validación');
                return;
            }

            const confirm = await Swal.fire({
                title: '¿Cambiar contraseña?',
                html: `¿Cambiar la contraseña de <b>${(this.usuario_password.NOMBRE || ('ID ' + this.usuario_password.ID_USUARIO))}</b>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, cambiar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            });
            if(!confirm.isConfirmed) return;

            this.cargando = true;

            let response = await axios.put(`${GLOBAL_APISERVER}/private/administrador/usuarios/cambiar_password/`, {
                id_usuario: this.usuario_password.ID_USUARIO,
                nueva_password: (this.usuario_password.NUEVA_PASSWORD || '').trim()
            });

            this.cargando = false;

            if(response?.data?.response === 'success')
            {
                toastr.success(response.data.message || 'Contraseña actualizada.', response.data.title || 'Éxito');
                this.limpiar_formulario_password();
                $('#modal_cambiar_password').modal('hide');
            }
            else
            {
                const title = response?.data?.title || 'No se pudo actualizar';
                const msg   = response?.data?.message || 'Ocurrió un problema al actualizar la contraseña.';
                const code  = response?.data?.data?.codigo_error ? ` (${response.data.data.codigo_error})` : '';
                toastr.error(msg + code, title);
            }
        }
    }
});

window.app_modal_vista_inicio = new Vue(
{
    el: '#modal-vista-inicio-app',

    data:
    {
        cargando: false,
        usuario_vista_inicio: {ID_USUARIO: null, NOMBRE: ''},
        vista_inicio_seleccionada: '',
        vistas_disponibles: []
    },

    methods:
    {
        abrir_modal: async function(id_usuario, nombre = '')
        {
            this.usuario_vista_inicio = {
                ID_USUARIO: id_usuario || null,
                NOMBRE: (nombre ?? '').toString().trim()
            };
            this.vista_inicio_seleccionada = '';
            this.vistas_disponibles = [];
            this.cargando = false;

            await this.cargar_vistas_disponibles(id_usuario);
            await this.cargar_vista_inicio_actual(id_usuario);

            this.$nextTick(() =>
            {
                const $modal = $('#modal_vista_inicio');
                if($modal.length) { $modal.modal('show'); }
            });
        },

        cargar_vistas_disponibles: async function(id_usuario)
        {
            if(!id_usuario) return;

            let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/usuarios/vistas-disponibles/?id_usuario=${id_usuario}`);
            if(response?.data?.response === 'success')
            {
                this.vistas_disponibles = response.data.data || [];
            }
            else
            {
                toastr.error(response?.data?.message || 'No se pudieron cargar las vistas', response?.data?.title || 'Error');
                this.vistas_disponibles = [];
            }
        },

        cargar_vista_inicio_actual: async function(id_usuario)
        {
            if(!id_usuario) return;

            let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/usuarios/vista-inicio/?id_usuario=${id_usuario}`);
            if(response?.data?.response === 'success' && response.data.vista)
            {
                this.vista_inicio_seleccionada = response.data.vista.ID || '';
            }
            else
            {
                this.vista_inicio_seleccionada = '';
            }
        },

        guardar_vista_inicio: async function()
        {
            if(!this.usuario_vista_inicio.ID_USUARIO)
            {
                toastr.error('No se pudo identificar al usuario', 'Error');
                return;
            }

            this.cargando = true;

            let response = await axios.post(`${GLOBAL_APISERVER}/private/administrador/usuarios/vista-inicio/guardar/`, {
                id_usuario: this.usuario_vista_inicio.ID_USUARIO,
                id_vista: this.vista_inicio_seleccionada || ""
            });

            this.cargando = false;

            if(response?.data?.response === 'success')
            {
                if(!this.vista_inicio_seleccionada || this.vista_inicio_seleccionada === '')
                {
                    toastr.success('Vista de inicio removida correctamente', '', {timeOut: 2000});
                }
                else
                {
                    const vista_nombre = this.vistas_disponibles.find(v => v.ID === this.vista_inicio_seleccionada)?.NOMBRE || 'Vista';
                    toastr.success(`Vista de inicio "${vista_nombre}" guardada correctamente`, '', {timeOut: 2000});
                }
                $('#modal_vista_inicio').modal('hide');
            }
            else
            {
                const title = response?.data?.title || 'No se pudo guardar';
                const msg = response?.data?.message || 'Ocurrió un problema al guardar la vista de inicio.';
                toastr.error(msg, title);
            }
        }
    }
});

window.app_modal_vista_inicio_instancia = new Vue(
{
    el: '#modal-vista-inicio-instancia-app',

    data:
    {
        cargando: false,
        vista_inicio_instancia_seleccionada: '',
        vistas_instancia_disponibles: []
    },

    methods:
    {
        abrir_modal: async function()
        {
            this.vista_inicio_instancia_seleccionada = '';
            this.vistas_instancia_disponibles = [];
            this.cargando = false;

            await this.cargar_vistas_instancia();
            await this.cargar_vista_inicio_instancia_actual();

            this.$nextTick(() =>
            {
                const $modal = $('#modal_vista_inicio_instancia');
                if($modal.length) { $modal.modal('show'); }
            });
        },

        cargar_vistas_instancia: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/instancia/vistas-todas/`);
            if(response?.data?.response === 'success')
            {
                this.vistas_instancia_disponibles = response.data.data || [];
            }
            else
            {
                toastr.error(response?.data?.message || 'No se pudieron cargar las vistas', response?.data?.title || 'Error');
                this.vistas_instancia_disponibles = [];
            }
        },

        cargar_vista_inicio_instancia_actual: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/instancia/vista-inicio/`);
            if(response?.data?.response === 'success' && response.data.vista)
            {
                this.vista_inicio_instancia_seleccionada = response.data.vista.ID || '';
            }
            else
            {
                this.vista_inicio_instancia_seleccionada = '';
            }
        },

        guardar_vista_inicio_instancia: async function()
        {
            this.cargando = true;

            let response = await axios.post(`${GLOBAL_APISERVER}/private/administrador/instancia/vista-inicio/guardar/`, {
                id_vista: this.vista_inicio_instancia_seleccionada || ""
            });

            this.cargando = false;

            if(response?.data?.response === 'success')
            {
                if(!this.vista_inicio_instancia_seleccionada || this.vista_inicio_instancia_seleccionada === '')
                {
                    toastr.success('Vista de inicio de la instancia removida correctamente', '', {timeOut: 2000});
                }
                else
                {
                    const vista_nombre = this.vistas_instancia_disponibles.find(v => v.ID === this.vista_inicio_instancia_seleccionada)?.NOMBRE || 'Vista';
                    toastr.success(`Vista de inicio de la instancia "${vista_nombre}" guardada correctamente`, '', {timeOut: 2000});
                }
                $('#modal_vista_inicio_instancia').modal('hide');
            }
            else
            {
                const title = response?.data?.title || 'No se pudo guardar';
                const msg = response?.data?.message || 'Ocurrió un problema al guardar la vista de inicio.';
                toastr.error(msg, title);
            }
        }
    }
});

window.app_modal_editar_permisos = new Vue(
{
    el: '#modal-editar-permisos-app',

    data:
    {
        cargando_permisos: false,
        guardando_permisos: false,
        usuario_permisos: {ID_USUARIO: null, NOMBRE: ''},
        permisos_modulos_vistas: []
    },

    methods:
    {
        abrir_modal: async function(id_usuario, nombre = '')
        {
            this.usuario_permisos = {
                ID_USUARIO: id_usuario || null,
                NOMBRE: (nombre ?? '').toString().trim()
            };
            this.permisos_modulos_vistas = [];
            this.cargando_permisos = false;
            this.guardando_permisos = false;

            await this.cargar_permisos_usuario(id_usuario);

            this.$nextTick(() =>
            {
                const $modal = $('#modal_editar_permisos_manuales');
                if($modal.length) { $modal.modal('show'); }
            });
        },

        cargar_permisos_usuario: async function(id_usuario)
        {
            if(!id_usuario) return;

            this.cargando_permisos = true;

            let response = await axios.get(`${GLOBAL_APISERVER}/private/administrador/modulosvistas/checked/byinstanciausuario/?usuario=${id_usuario}`);

            this.cargando_permisos = false;

            if(response?.data?.response === 'success')
            {
                const modulos = response.data.data || [];
                modulos.forEach(m =>
                {
                    m.EXPANDIDO = false;
                    if(!m.VISTAS) m.VISTAS = [];
                });
                this.permisos_modulos_vistas = modulos;
            }
            else
            {
                toastr.error(response?.data?.message || 'No se pudieron cargar los permisos', response?.data?.title || 'Error');
                this.permisos_modulos_vistas = [];
            }
        },

        contar_vistas_check(modulo)
        {
            if(!modulo || !modulo.VISTAS) return 0;
            return modulo.VISTAS.filter(v => v.CHECKED).length;
        },

        toggle_modulo_check: async function(modulo)
        {
            const checked = modulo.CHECKED;
            const id_usuario = this.usuario_permisos.ID_USUARIO;

            if(!id_usuario || !modulo.ID_MODULO)
            {
                toastr.error('Datos inválidos', 'Error');
                return;
            }

            this.guardando_permisos = true;

            const post_data_modulo = {
                ID_USUARIO: id_usuario,
                ID_MODULO: modulo.ID_MODULO
            };

            if(checked)
            {
                let response = await axios.post(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-modulo/`, post_data_modulo);

                if(response?.data?.response === 'success')
                {
                    const vistas = modulo.VISTAS || [];
                    let vistas_activadas = 0;

                    for(const vista of vistas)
                    {
                        const post_data_vista = {
                            ID_USUARIO: id_usuario,
                            ID_VISTA: vista.ID
                        };

                        let response_vista = await axios.post(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-vista/`, post_data_vista);

                        if(response_vista?.data?.response === 'success')
                        {
                            vistas_activadas++;
                        }
                    }

                    this.guardando_permisos = false;
                    toastr.success(`Módulo y ${vistas_activadas} vista(s) activadas`, 'Éxito');
                    await this.cargar_permisos_usuario(id_usuario);
                }
                else
                {
                    this.guardando_permisos = false;
                    toastr.error(response?.data?.message || 'Error al activar módulo', 'Error');
                    await this.cargar_permisos_usuario(id_usuario);
                }
            }
            else
            {
                const vistas = modulo.VISTAS || [];
                let vistas_desactivadas = 0;

                for(const vista of vistas)
                {
                    const post_data_vista = {
                        ID_USUARIO: id_usuario,
                        ID_VISTA: vista.ID
                    };

                    let response_vista = await axios.delete(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-vista/`, {data: post_data_vista});

                    if(response_vista?.data?.response === 'success')
                    {
                        vistas_desactivadas++;
                    }
                }

                let response = await axios.delete(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-modulo/`, {data: post_data_modulo});

                this.guardando_permisos = false;

                if(response?.data?.response === 'success')
                {
                    toastr.success(`Módulo y ${vistas_desactivadas} vista(s) desactivadas`, 'Éxito');
                    await this.cargar_permisos_usuario(id_usuario);
                }
                else
                {
                    toastr.error(response?.data?.message || 'Error al desactivar módulo', 'Error');
                    await this.cargar_permisos_usuario(id_usuario);
                }
            }
        },

        toggle_vista_check: async function(modulo, vista, event)
        {
            event.preventDefault();

            const estado_actual = vista.CHECKED;
            const nuevo_estado = !estado_actual;
            const id_usuario = this.usuario_permisos.ID_USUARIO;

            if(!id_usuario || !vista.ID)
            {
                toastr.error('Datos inválidos', 'Error');
                return;
            }

            this.guardando_permisos = true;

            const post_data_vista = {
                ID_USUARIO: id_usuario,
                ID_VISTA: vista.ID
            };

            const post_data_modulo = {
                ID_USUARIO: id_usuario,
                ID_MODULO: modulo.ID_MODULO
            };

            if(nuevo_estado)
            {
                if(!modulo.CHECKED)
                {
                    let response_modulo = await axios.post(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-modulo/`, post_data_modulo);

                    if(response_modulo?.data?.response !== 'success')
                    {
                        this.guardando_permisos = false;
                        toastr.error(response_modulo?.data?.message || 'Error al activar módulo', 'Error');
                        await this.cargar_permisos_usuario(id_usuario);
                        return;
                    }
                }

                let response = await axios.post(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-vista/`, post_data_vista);

                this.guardando_permisos = false;

                if(response?.data?.response === 'success')
                {
                    vista.CHECKED = true;
                    toastr.success(response.data.message || 'Vista activada', 'Éxito');
                    await this.cargar_permisos_usuario(id_usuario);
                }
                else
                {
                    toastr.error(response?.data?.message || 'Error al activar vista', 'Error');
                    await this.cargar_permisos_usuario(id_usuario);
                }
            }
            else
            {
                let response = await axios.delete(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-vista/`, {data: post_data_vista});

                if(response?.data?.response === 'success')
                {
                    vista.CHECKED = false;

                    const vistas = modulo.VISTAS || [];
                    const quedan_vistas_activas = vistas.some(v => v.CHECKED && v.ID !== vista.ID);

                    if(!quedan_vistas_activas)
                    {
                        let response_modulo = await axios.delete(`${GLOBAL_APISERVER}/private/administrador/intancia-usuario-modulo/`, {data: post_data_modulo});

                        if(response_modulo?.data?.response === 'success')
                        {
                            this.guardando_permisos = false;
                            toastr.success('Vista y módulo desactivados', 'Éxito');
                            await this.cargar_permisos_usuario(id_usuario);
                        }
                        else
                        {
                            this.guardando_permisos = false;
                            toastr.warning('Vista desactivada pero error al desactivar módulo', 'Atención');
                            await this.cargar_permisos_usuario(id_usuario);
                        }
                    }
                    else
                    {
                        this.guardando_permisos = false;
                        toastr.success(response.data.message || 'Vista desactivada', 'Éxito');
                        await this.cargar_permisos_usuario(id_usuario);
                    }
                }
                else
                {
                    this.guardando_permisos = false;
                    toastr.error(response?.data?.message || 'Error al desactivar vista', 'Error');
                    await this.cargar_permisos_usuario(id_usuario);
                }
            }
        }
    }
});
