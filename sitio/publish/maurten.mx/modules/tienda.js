axios.defaults.headers.common['token'] = global_token; // for all requests

if(!window.EventBus)
{
    window.EventBus = new Vue();
}

let app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categorias: [],
        categoria_actual: '',
        categoria_actual_nombre: 'Todos los productos',
        busqueda: '',
        producto_carrito: '',
        productos: [],
        productos_total: [],
        pagina: 1,
        total_registros: 0,
        total_de_paginas: 0,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        cantidades_registros: [12, 24, 48, 96],
        cantidad_registros_elegida: 12,
        modal_alternativas_visible: false,
        modal_reservas: false,
        producto_modal: {},
        evento_activo: null,
        nombre_evento: '',
        datos_reserva: {
            nombre: '',
            email: ''
        }
    },

    mounted: async function()
    {
        await this.get_categorias();
        
        const urlParams = new URLSearchParams(window.location.search);
        const categoriaUrl = urlParams.get('categoria');
        if(categoriaUrl)
        {
            const categoria = this.categorias.find(cat => cat.NOMBRE_CORTO_CATEGORIA === categoriaUrl);
            if(categoria)
            {
                this.categoria_actual = categoria.ID;
                this.categoria_actual_nombre = categoria.NOMBRE_CORTO_CATEGORIA;
            }
        }
        
        this.get_total_productos();
        this.filtrar_productos();
        this.GLOBAL_ID = GLOBAL_ID || 0;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },

    watch:
    {
        categoria_actual: async function(nuevaCategoria, anteriorCategoria)
        {
            const categoria = this.categorias.find(cat => cat.ID === nuevaCategoria);
            this.categoria_actual_nombre = categoria ? categoria.NOMBRE_CORTO_CATEGORIA : 'Todos los productos';
            await this.ir_inicio_productos();
            await this.filtrar_productos();
        },
    },

    methods:
    {
        get_categorias: async function() {
            const response = await axios.get(`${global_apiserver}/public/nodum/categorias/`);
            
            if (response.data.response === "success")
            {
                const categorias = response.data.data;

                
                const orden = ['Geles', 'Drink Mixes', 'Solids', 'Collections', 'Bicarb', 'Accesorios'];

                
                this.categorias = categorias.sort((a, b) => {
                    const idxA = orden.indexOf(a.NOMBRE_CORTO_CATEGORIA);
                    const idxB = orden.indexOf(b.NOMBRE_CORTO_CATEGORIA);
                    return (idxA === -1 ? 999 : idxA) - (idxB === -1 ? 999 : idxB);
                });
            }else
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        },


        refreshUUID()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },

        get_total_productos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/existencias_cero/?id_usuario=${GLOBAL_ID}&busqueda=${this.busqueda}&categoria=${this.categoria_actual}`)
            if(response.data.response !== 'success')
            {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Ok");
            }
            this.total_registros = response.data.data.total;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
        },

        async filtrar_productos() 
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/existencias_cero/?id_usuario=${GLOBAL_ID}&busqueda=${this.busqueda}&categoria=${this.categoria_actual}&pagina=${this.pagina}&registros_pagina=${this.cantidad_registros_elegida}`)
            if(response.data.response !== 'success')
            {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Ok");
            }
            else
            {
                const lista = response.data.data.result || [];
                this.productos = lista.map(p => ({
                    ...p,
                PRODUCTO_AGOTADO: Number(p.PRODUCTO_AGOTADO || 0),
                EXISTENCIAS: Number(p.EXISTENCIAS || 0),
                }));
                this.ordenar_productos_prioritarios();
            }
            
        },

        esta_agotado(p) 
                {
                    const flag_agotado = Number(p.PRODUCTO_AGOTADO) === 1;
                    const sin_stock = Number(p.EXISTENCIAS) <= 0;
                    return flag_agotado || sin_stock;
                },

        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio_productos();
            await this.filtrar_productos();
        },

        ir_inicio_productos: async function()
        {
            this.pagina = 1;
            await this.get_total_productos();
        },

        mover_pagina: async function(nuevaPagina)
        {
            if(nuevaPagina < 1 || nuevaPagina > this.total_de_paginas || nuevaPagina === this.pagina)
            {
                return;
            }
            this.pagina = nuevaPagina;
            await this.filtrar_productos();
        },

        asignar_categoria: async function(nombreCategoria)
        {
            if(this.categoria_actual === nombreCategoria)
            {
                this.categoria_actual = ''
            }
            else
            {
                this.categoria_actual = nombreCategoria
            }
            this.ir_inicio_productos();
            await this.filtrar_productos();
        },

        ruta_a_imagen(nombre_imagen)
        {
            if(!nombre_imagen)
            {
                return global_reposerver + "/nodum/inventario-productos/no-image.png";
            }
            if(nombre_imagen.startsWith("http://") || nombre_imagen.startsWith("https://"))
            {
                return nombre_imagen;
            }
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },

        validar_pickup_carrito: function(productos_carrito, nuevo_producto)
        {
            if(!productos_carrito || !Array.isArray(productos_carrito) || productos_carrito.length === 0)
            {
                return true;
            }

            const productos_diferentes = productos_carrito.filter(p => parseInt(p.ID_PRODUCTO, 10) !== parseInt(nuevo_producto.ID, 10));
            
            if(productos_diferentes.length === 0)
            {
                return true;
            }

            const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
            const productos_sin_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 0);
            const nuevo_permite_pickup = parseInt(nuevo_producto.PERMITE_PICKUP, 10) === 1;

            if(productos_con_pickup.length > 0 && !nuevo_permite_pickup)
            {
                return false;
            }

            if(productos_sin_pickup.length > 0 && nuevo_permite_pickup)
            {
                return false;
            }

            return true;
        },

        agregar_carrito: async function(producto)
        {

            
            this.producto_carrito = this.productos.find(prod => prod.ID === producto.ID_PRODUCTO)
            const carrito = (appCarritoHeader && appCarritoHeader.productos) ? appCarritoHeader.productos : [];

            if (this.esta_agotado(this.producto_carrito)) 
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Producto agotado',
                    html: `"${this.producto_carrito.NOMBRE_PRODUCTO}" no se puede agregar al carrito.`,
                });
                return;
            }
            if(this.producto_carrito.RESTRINGIDO === "SI" && usuario === "")
            {
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Producto restringido',
                    html: `"${this.producto_carrito.NOMBRE_PRODUCTO}" es un producto restringido.<br>Para adquirir este producto necesitas contar con un usuario autorizado.`,
                    confirmButtonText: 'Solicitar usuario',
                    allowOutsideClick: false
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.href = './login?solicitar_usuario=1';
                    }
                });
            }
            else
            {
                if(!this.validar_pickup_carrito(carrito, this.producto_carrito))
                {
                    const productos_diferentes = (carrito && Array.isArray(carrito)) ? carrito.filter(p => parseInt(p.ID_PRODUCTO, 10) !== parseInt(this.producto_carrito.ID, 10)) : [];
                    const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
                    const nuevo_permite_pickup = parseInt(this.producto_carrito.PERMITE_PICKUP, 10) === 1;
                    
                    let mensaje = '';
                    if(productos_con_pickup.length > 0 && !nuevo_permite_pickup)
                    {
                        mensaje = `No puedes agregar "${this.producto_carrito.NOMBRE_PRODUCTO}" porque ya tienes productos que solo permiten pickup en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
                    }
                    else
                    {
                        mensaje = `No puedes agregar "${this.producto_carrito.NOMBRE_PRODUCTO}" porque ya tienes productos de envío a domicilio en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
                    }
                    
                    Swal.fire(
                    {
                        icon: 'warning',
                        title: 'No se puede agregar el producto',
                        html: mensaje,
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: this.GLOBAL_ID, uuid: this.uuid });
                if(response.data.response == "success")
                {
                    if(response.data.UUID_USER_NOT_LOGGED_IN)
                    {
                        localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                        this.refreshUUID();
                    }
                    window.EventBus.$emit('carrito_actualizado');
                    Swal.fire(
                    {
                        title: "Producto agregado",
                        text: "Su producto se agrego a su carrito",
                        icon: "success",
                        timer: 1500
                    });
                }
                else if(response.data.message.includes("Duplicate entry '"))
                {
                    localStorage.removeItem("UUID_USER_NOT_LOGGED_IN");
                    this.refreshUUID();
                    const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: this.GLOBAL_ID, uuid: this.uuid });
                    if(response.data.response == "success")
                    {
                        localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                        this.refreshUUID();
                    }
                    window.EventBus.$emit('carrito_actualizado');
                    Swal.fire(
                    {
                        title: "Producto agregado",
                        text: "Su producto se agrego a su carrito",
                        icon: "success",
                        timer: 1500
                    });
                }
                else
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
                localStorage.setItem("carrito_updated", Date.now());
            }
        },

        ir_login()
        {
            window.location.href = 'login';
        },

        envio_gratis(caracteristicas)
        {
            if(!caracteristicas || !Array.isArray(caracteristicas))
            {
                return false;
            }
            else
            {
                return caracteristicas.some(
                    c => c.CARACTERISTICA === 'Pickup (yes / no)' && c.DETALLE.toLowerCase() === 'yes'
                );
            }
        },
        checar_evento_activo(caracteristicas){
            if(!caracteristicas || !Array.isArray(caracteristicas))
            {
                return false;
            }
            else
            {
                const evento = caracteristicas.find(c => c.CARACTERISTICA === 'Evento');
                return evento && evento.DETALLE && evento.DETALLE.trim() !== '' ? evento.DETALLE : null;
            }

            
        },
        

        obtener_porciones(caracteristicas)
        {
            if(!caracteristicas || !Array.isArray(caracteristicas))
            {
                return null;
            }
            else
            {
                const porcion = caracteristicas.find(c => c.CARACTERISTICA === 'Porciones');
                return porcion ? porcion.DETALLE : null;
            }
        },

        actualizar_nombre_categoria: function()
        {
            const categoria = this.categorias.find(cat => cat.CLAVE_INTERNA_CATEGORIA === this.categoria_actual);
            this.categoria_actual_nombre = categoria ? categoria.NOMBRE_CORTO_CATEGORIA : '';
        },

        formatear_precio: function(precio)
        {
            return precio.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        },

        es_bicarb: function(producto)
        {
            if (!producto || !producto.NOMBRE_PRODUCTO)
            {
                return false;
            }
            else
            {
                return producto.NOMBRE_PRODUCTO.toLowerCase().includes('bicarb');
            }
        },

        es_drinkmix: function(producto)
        {
            if (!producto || !producto.CATEGORIA)
            {
                return false;
            }
            else
            {
                return producto.CATEGORIA === "Drink Mixes";
            }
        },

        obtener_alternativas_compra: function(caracteristicas)
        {
            if(!caracteristicas || !Array.isArray(caracteristicas))
            {
                return null;
            }
            else
            {
                const alternativa = caracteristicas.find(c => c.CARACTERISTICA === 'Alternativas de compra');
                return alternativa ? alternativa.DETALLE : null;
            }
        },

        obtener_enlaces_alternativas: function(caracteristicas)
        {
            const alternativas = this.obtener_alternativas_compra(caracteristicas);
            if(!alternativas)
            {
                return [];
            }
            return alternativas.split(',').map(link => link.trim()).filter(link => link);
        },

        es_enlace_amazon: function(enlace)
        {
            return enlace.includes('amazon') || enlace.includes('a.co');
        },

        mostrar_modal_alternativas: function(producto)
        {
            this.producto_modal = producto;
            this.modal_alternativas_visible = true;
            document.body.style.overflow = 'hidden';
        },

        mostrar_modal_reserva(){
            this.modal_reservas= true;
        },
        cerrar_modal_reserva: function()
        {
            this.modal_reservas = false;
        },

        enviar_reservacion: async function(){
            let nombre = this.datos_reserva.nombre ? this.datos_reserva.nombre.trim() : '';
            let email = this.datos_reserva.email ? this.datos_reserva.email.trim() : '';

            if(!nombre || nombre === '' || !email || email === '')
            {
                this.cerrar_modal_reserva();
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    html: 'Por favor completa todos los campos antes de enviar  formulario.',
                });
                return;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(email))
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Email inválido',
                    html: 'Por favor ingresa un email válido.',
                });
                return;
            }

            let data={
                nombre_completo: nombre,
                email: email
            }
            let response = await axios.post(`${global_apiserver}/public/nodum/reservar_producto/`, data);

            if(response.data.response === 'success'){
                this.cerrar_modal_reserva();
                Swal.fire({
                    icon: 'success',
                    title: 'Reservación enviada',
                    text: 'Tu reservación ha sido enviada con éxito. Nos pondremos en contacto contigo pronto.',
                    timer: 3000
                }).then(() => {
                    this.modal_reservas = false;
                    this.datos_reserva.nombre = '';
                    this.datos_reserva.email = '';
                    document.body.style.overflow = 'auto';
                });
                
            }
            else
            {
                this.cerrar_modal_alternativas();
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                }).then((_result) => 
                {
                    window.location.reload();
                });
            }

        },

        cerrar_modal_alternativas: function()
        {
            this.modal_alternativas_visible = false;
            this.producto_modal = {};
            document.body.style.overflow = 'auto';
        },

        ordenar_productos_prioritarios: function()
        {
            const pickup = [];
            const otros = [];
            for(let i = 0; i < this.productos.length; i++)
            {
                const p = this.productos[i];
                if(this.envio_gratis(p.CARACTERISTICAS) || this.checar_evento_activo(p.CARACTERISTICAS))
                {
                    pickup.push(p);
                }
                else
                {
                    otros.push(p);
                }
            }
            this.productos = [].concat(pickup, otros);

        },
    
        
        
    }
});