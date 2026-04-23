axios.defaults.headers.common['token'] = global_token; // for all requests
if(!window.EventBus)
{
    window.EventBus = new Vue();
}

var appSearch = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_producto: "",
        ruta_global: "",
        detalles_producto: [],
        cantidad: 1,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        secciones_personalizadas: [],
        galeria_imagenes: [],
        modal_reservas: false,
        datos_reserva: {
            nombre: '',
            email: ''
        },
        es_drinkmix: false,
        // --- INICIO solución temporal carrusel paquetes ---
        slideActualPaquete: 0,
        slideActualNutri: {},
        

        slideActualDeclaracionNutrimental: 0,
        // --- FIN solución temporal carrusel paquetes ---
        evento_activo:null,
        monto_seleccionado: 0,
        monto_personalizado: null,
        montos_predefinidos: [250, 500, 750, 1000, 2000]
    },

    mounted: function()
    {
        this.id_producto = global_id_producto;
        this.ruta_global = global_reposerver;
        this.get_detalles_producto();
        this.get_producto_personalizado();
        this.GLOBAL_ID = GLOBAL_ID || 0;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        window.EventBus.$on('carrito_actualizado', () =>
        {
            this.get_carrito();
        });
        this.$nextTick(() =>
        {
            this.mostrarSlidePaquete(0);
            this.mostrarSlideDeclaracionNutrimental(0);
        });
        if(window.location.hash === "#elige-tamano")
        {
            this.$nextTick(() =>
            {
                setTimeout(() =>
                {
                    const el = document.getElementById("elige-tamano");
                    if(el)
                    {
                        el.scrollIntoView(
                        {
                            behavior: "smooth"
                        });
                    }
                }, 300);
            });
        }
        
    },

    beforeDestroy()
    {
        window.EventBus.$off('carrito_actualizado');
    },

    computed:
    {
        detalle_ingredientes()
        {
            const caracteristicas = this.detalles_producto.CARACTERISTICAS || [];
            const ingrediente = caracteristicas.find(c => c.CARACTERISTICA === "Ingredientes");
            if(!ingrediente || !ingrediente.DETALLE || !ingrediente.DETALLE.trim())
            {
                return "Información no disponible.";
            }
            return ingrediente.DETALLE;
        },

        detalle_info_nutrimental()
        {
            const caracteristicas = this.detalles_producto.CARACTERISTICAS || [];
            const info_nutrimental = caracteristicas.find(c => c.CARACTERISTICA === "Declaración nutrimental");
            if(!info_nutrimental || !info_nutrimental.DETALLE || !info_nutrimental.DETALLE.trim())
            {
                return "Información no disponible.";
            }
            return info_nutrimental.DETALLE;
        },

        imagenes_declaracion_nutrimental()
        {
            const caracteristicas = this.detalles_producto.CARACTERISTICAS || [];
            const info_nutrimental = caracteristicas.find(c => c.CARACTERISTICA === "Declaración nutrimental");
            if(!info_nutrimental || !info_nutrimental.DETALLE || !info_nutrimental.DETALLE.trim())
            {
                return [];
            }
            const nombres = info_nutrimental.DETALLE.split(',').map(nombre => nombre.trim());
            const imagenes = [];
            nombres.forEach(nombre =>
            {
                const imagen = this.obtener_imagen_declaracion_nutrimental(nombre);
                if(imagen)
                {
                    imagenes.push(
                    {
                        nombre: nombre,
                        imagen: imagen
                    });
                }
            });
            return imagenes;
        },

        detalle_descripcion_adicional()
        {
            const caracteristicas = this.detalles_producto.CARACTERISTICAS || [];
            const descripcion_adicional = caracteristicas.find(c => c.CARACTERISTICA === "Descripción adicional");
            return descripcion_adicional ? descripcion_adicional.DETALLE : "";
        },

        esBicarb()
        {
            const nombre = this.detalles_producto.GENERAL?.NOMBRE_PRODUCTO || "";
            return nombre.trim().toLowerCase().startsWith('bicarb system') || nombre.startsWith('Bicarb System');
        },

        esTarjetaRegalo()
        {
            const es_tarjeta = this.detalles_producto.GENERAL?.ES_TARJETA_REGALO;
            const resultado = es_tarjeta === 1 || es_tarjeta === "1" || Number(es_tarjeta) === 1;
            return resultado;
        },

        nombre_producto_modificado()
        {
            const nombre = (this.detalles_producto.GENERAL?.NOMBRE_PRODUCTO || "").toLowerCase();
            if(nombre === "drink mix 320 caf 100")
            {
                return "Drink Mix<br>320 CAF 100";
            }
            return this.detalles_producto.GENERAL?.NOMBRE_PRODUCTO || "";
        },

        obtener_categoria_producto()
        {
            if(this.detalles_producto.CATEGORIAS && this.detalles_producto.CATEGORIAS.length > 0)
            {
                return this.detalles_producto.CATEGORIAS[0].NOMBRE_CORTO_CATEGORIA;
            }
            return '';
        },

        nombre_sin_br()
        {
            const nombre = this.detalles_producto.GENERAL?.NOMBRE_PRODUCTO || "";
            return nombre.replace(/<br\s*\/?>/gi, ' ');
        },

        bloques_grid(){
            const grid = [];
            let i = 0;

            while(i < this.secciones_personalizadas.length){
                const seccion = this.secciones_personalizadas[i];

                if(this.es_especial(seccion)){
                    grid.push({
                        tipo: 'especial',
                        seccion: seccion
                    });
                    i++;
                }
                else if(this.esSeccionCompleta(seccion))
                {

                    const secciones_completas =[];

                    let j = i;

                    while(j < this.secciones_personalizadas.length && this.esSeccionCompleta(this.secciones_personalizadas[j]) && !this.es_especial(this.secciones_personalizadas[j]) && secciones_completas.length < 4){
                        secciones_completas.push(this.secciones_personalizadas[j]);
                        j++;
                    }

                    if(secciones_completas.length >= 3){
                        grid.push({
                            tipo: 'columnas',
                            secciones: secciones_completas
                        });
                        i = j;
                    }
                    else
                        {
                        grid.push({
                            tipo: 'individual',
                            seccion: [seccion]
                        });
                        i++;
                    }

                }
                else
                {
                    grid.push({
                        tipo: 'individual',
                        seccion: [seccion]
                    });
                    i++;
                }

            }
           console.log(grid);
            return grid;
        },
        
    },

    methods:
    {
        get_detalles_producto: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/producto_simple/?id_usuario=${this.GLOBAL_ID}&id=${this.id_producto}`);
            if(response.data.response == "success")
            {
                this.detalles_producto = response.data.data
                const g = this.detalles_producto.GENERAL ||
                {};
                g.PRODUCTO_AGOTADO = Number(g.PRODUCTO_AGOTADO || 0);
                g.EXISTENCIAS = Number(g.EXISTENCIAS ?? 0);
                g.PERMITE_PICKUP = Number(g.PERMITE_PICKUP || 0);
                g.ES_TARJETA_REGALO = Number(g.ES_TARJETA_REGALO || 0);
                this.$set(this.detalles_producto, 'GENERAL', g);
                this.checar_evento_activo(this.detalles_producto.CARACTERISTICAS);
                 if(this.detalles_producto.CATEGORIAS[0].NOMBRE_CORTO_CATEGORIA === "Drink Mixes"){
                    this.es_drinkmix = true;
                }


            }
            let url = window.location.href;
            let partes_url = url.split("/");
            this.id_producto = partes_url.slice(-1)[0];
            if(this.id_producto.includes("?"))
            {
                let urlParams = new URLSearchParams(this.id_producto.split("?")[1]);
                let busqueda = urlParams.get("buscar");
                if(busqueda)
                {
                    window.location.href = `../tienda?buscar=${busqueda}`;
                    return;
                }
            }
        },

        esta_agotado: function(p)
        {
            if(!p) return false;
            const flag_agotado = Number(p.PRODUCTO_AGOTADO) === 1;
            const sin_stock = Number(p.EXISTENCIAS) <= 0;
            return flag_agotado || sin_stock;
        },

        formatear_precio: function(precio)
        {
            return precio.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        },

        get_producto_personalizado: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/producto_personalizado/?id=${this.id_producto}`);
            if(response.data.response == "success")
            {
                this.seccion_personalizada = response.data.seccion_personalizada || [];
                this.secciones_personalizadas = response.data.seccion_personalizada.map(seccion => (
                {
                    imagen: seccion.IMAGEN || '',
                    titulo: seccion.TITULO || '',
                    descripcion: seccion.DESCRIPCION || ''
                }));
                this.galeria_imagenes = response.data.galeria_imagenes || [];
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error al obtener sección y galeria de imagenes personalizada',
                    html: response.data.message
                });
            }
            
        },
        

        verificar_imagen: async function(nombre_imagen)
        {
            let url = global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
            try
            {
                const response = await fetch(url,
                {
                    method: "HEAD"
                });
                this.imagen_existe = response.ok;
            }
            catch (error)
            {
                this.imagen_existe = false;
            }
        },

        ruta_a_imagen()
        {
            if(this.detalles_producto.GENERAL.IMAGEN)
            {
                this.verificar_imagen(this.detalles_producto.GENERAL.IMAGEN);
                return global_reposerver + "/nodum/inventario-productos/" + this.detalles_producto.GENERAL.IMAGEN;
            }
            else
                return "";
        },

        ruta_galeria_imagenes()
        {
            if(this.galeria_imagenes.length > 0)
            {
                return this.galeria_imagenes.map(imagen => global_reposerver + "/nodum/inventario-productos/" + imagen.IMAGEN);
            }
            else
                return [];
        },

        ruta_imagen_seccion(imagen)
        {
            if(imagen)
            {
                return global_reposerver + "/nodum/inventario-productos/" + imagen;
            }
            return '';
        },

        refreshUUID()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },

        cambiar_cantidad: async function(valor)
        {
            let nuevo_valor = this.cantidad + parseInt(valor)
            if(nuevo_valor < 1)
            {
                nuevo_valor = 1
            }
            this.cantidad = nuevo_valor
        },

        validar_pickup_carrito: function(productos_carrito, nuevo_producto)
        {
            if(!productos_carrito || !Array.isArray(productos_carrito) || productos_carrito.length === 0)
            {
                return true;
            }

            const nuevo_id = nuevo_producto.ID || nuevo_producto.id_producto || this.id_producto;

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


        agregar_productos_carrito: async function()
        {
            if(this.esTarjetaRegalo)
            {
                if(!this.monto_seleccionado || this.monto_seleccionado < 100)
                {
                    Swal.fire(
                    {
                        icon: 'warning',
                        title: 'Monto requerido',
                        text: 'Por favor selecciona un monto de al menos $100 MXN.',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false
                    });
                    return;
                }

                let response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/`, 
                { 
                    ID_PRODUCTO: this.id_producto, 
                    CANTIDAD: 1,
                    MONTO: this.monto_seleccionado,
                    id_usuario: this.GLOBAL_ID, 
                    uuid: this.uuid 
                });
                
                if(response.data.response == "success")
                {
                    if(response.data.UUID_USER_NOT_LOGGED_IN)
                    {
                        localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                        this.refreshUUID();
                    }
                    this.refreshUUID();
                    this.monto_seleccionado = 0;
                    this.monto_personalizado = null;
                    Swal.fire(
                    {
                        title: "Producto agregado",
                        text: "Su tarjeta de regalo se agregó a su carrito",
                        icon: "success",
                        timer: 1500
                    });
                    window.EventBus.$emit('carrito_actualizado');
                    localStorage.setItem("carrito_updated", Date.now());
                }
                else if(response.data.message && response.data.message.includes("Duplicate entry '"))
                {
                    localStorage.removeItem("UUID_USER_NOT_LOGGED_IN");
                    this.refreshUUID();
                    const response_retry = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/`, 
                    { 
                        ID_PRODUCTO: this.id_producto, 
                        CANTIDAD: 1,
                        MONTO: this.monto_seleccionado,
                        id_usuario: this.GLOBAL_ID, 
                        uuid: this.uuid 
                    });
                    if(response_retry.data.response == "success")
                    {
                        localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response_retry.data.UUID_USER_NOT_LOGGED_IN);
                        this.refreshUUID();
                    }
                    window.EventBus.$emit('carrito_actualizado');
                    localStorage.setItem("carrito_updated", Date.now());
                    Swal.fire(
                    {
                        title: "Producto agregado",
                        text: "Su tarjeta de regalo se agregó a su carrito",
                        icon: "success",
                        timer: 1500
                    });
                    this.monto_seleccionado = 0;
                    this.monto_personalizado = null;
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
                return;
            }

            if(this.esta_agotado(this.detalles_producto.GENERAL))
            {
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Producto agotado',
                    text: 'Este producto está agotado y no se puede agregar al carrito.',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false
                });
                return;
            }

            if(this.detalles_producto.GENERAL.RESTRINGIDO === "SI" && usuario === "")
            {
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Producto restringido',
                    html: `"${this.detalles_producto.GENERAL.NOMBRE_PRODUCTO}" es un producto restringido.<br>Para adquirir este producto necesitas contar con un usuario autorizado.`,
                    confirmButtonText: 'Solicitar usuario',
                    allowOutsideClick: false
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.href = '../login?solicitar_usuario=1';
                    }
                });
                return;
            }

            const carrito = (appCarritoHeader && appCarritoHeader.productos) ? appCarritoHeader.productos : [];
            
            const producto_para_validar = {
                ID: this.detalles_producto.GENERAL.ID,
                id_producto: this.id_producto,
                PERMITE_PICKUP: this.detalles_producto.GENERAL.PERMITE_PICKUP,
                NOMBRE_PRODUCTO: this.detalles_producto.GENERAL.NOMBRE_PRODUCTO
            };

            if(!this.validar_pickup_carrito(carrito, producto_para_validar))
            {
                const productos_diferentes = carrito.filter(p => {
                    const id_carrito = parseInt(p.ID_PRODUCTO, 10);
                    const id_nuevo = parseInt(this.detalles_producto.GENERAL.ID, 10);
                    return id_carrito !== id_nuevo;
                });
                
                const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
                const nuevo_permite_pickup = parseInt(this.detalles_producto.GENERAL.PERMITE_PICKUP, 10) === 1;
                
                let mensaje = '';
                if(productos_con_pickup.length > 0 && !nuevo_permite_pickup)
                {
                    mensaje = `No puedes agregar "${this.detalles_producto.GENERAL.NOMBRE_PRODUCTO}" porque ya tienes productos que solo permiten pickup en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
                }
                else
                {
                    mensaje = `No puedes agregar "${this.detalles_producto.GENERAL.NOMBRE_PRODUCTO}" porque ya tienes productos de envío a domicilio en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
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

            let response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/`, 
            { 
                ID_PRODUCTO: this.id_producto, 
                CANTIDAD: this.cantidad, 
                id_usuario: this.GLOBAL_ID, 
                uuid: this.uuid 
            });
            
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                this.refreshUUID();
                this.cantidad = 1
                Swal.fire(
                {
                    title: "Producto agregado",
                    text: "Su producto se agregó a su carrito",
                    icon: "success",
                    timer: 1500
                });
                window.EventBus.$emit('carrito_actualizado');
                localStorage.setItem("carrito_updated", Date.now());
            }
            else if(response.data.message.includes("Duplicate entry '"))
            {
                localStorage.removeItem("UUID_USER_NOT_LOGGED_IN");
                this.refreshUUID();
                const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/`, { ...producto, id_usuario: this.GLOBAL_ID, uuid: this.uuid });
                if(response.data.response == "success")
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                window.EventBus.$emit('carrito_actualizado');
                localStorage.setItem("carrito_updated", Date.now());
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
        },

        reescribir_a_uno: function()
        {
            if(this.cantidad < 1)
            {
                this.cantidad = 1
            }
        },

        seleccionar_monto: function(monto)
        {
            this.monto_seleccionado = monto;
            this.monto_personalizado = null;
        },

        usar_monto_personalizado: function()
        {
            if(this.monto_personalizado && parseFloat(this.monto_personalizado) >= 100)
            {
                this.monto_seleccionado = parseFloat(this.monto_personalizado);
            }
            else
            {
                this.monto_seleccionado = null;
            }
        },

        

        obtener_alternativas_compra: function(caracteristicas)
        {
            if(!caracteristicas) return null;
            for(let i = 0; i < caracteristicas.length; i++)
            {
                if(caracteristicas[i].CARACTERISTICA === "Alternativas de compra")
                {
                    return caracteristicas[i].DETALLE;
                }
            }
            return null;
        },

        obtener_enlaces_alternativas: function(caracteristicas)
        {
            const alternativas = this.obtener_alternativas_compra(caracteristicas);
            if(!alternativas) return [];
            return alternativas.split(',').map(enlace => enlace.trim()).filter(enlace => enlace.length > 0);
        },

        es_enlace_amazon: function(enlace)
        {
            return enlace.toLowerCase().includes('amazon');
        },

        numSlidesPaquete()
        {
            const div = document.createElement('div');
            div.innerHTML = this.detalle_ingredientes || '';
            return Array.from(div.querySelectorAll('.paquete-carrusel')).length;
        },

        numSlidesNutri(seccion)
        {
            const div = document.createElement('div');
            div.innerHTML = seccion.descripcion || '';
            return div.querySelectorAll('.paquete-carrusel-nutri').length;
        },

        mostrarSlidePaquete(idx)
        {
            const slides = document.querySelectorAll('.paquete-carrusel');
            slides.forEach((el, i) =>
            {
                el.style.display = (i === idx) ? '' : 'none';
            });
            this.slideActualPaquete = idx;
        },

        mostrarSlideNutri(seccionIndex, idx)
        {
            this.slideActualNutri = {
                ...this.slideActualNutri,
                [seccionIndex]: idx
            };
            this.$nextTick(() =>
            {
                const container = this.$el.querySelectorAll('.info-general-sec')[seccionIndex];
                if(!container) return;
                const slides = container.querySelectorAll('.paquete-carrusel-nutri');
                slides.forEach((el, i) =>
                {
                    el.style.display = (i === idx) ? '' : 'none';
                });
            });
        },

        mostrarSlideDeclaracionNutrimental(idx)
        {
            const slides = document.querySelectorAll('.declaracion-nutrimental-slide');
            slides.forEach((el, i) =>
            {
                el.style.display = (i === idx) ? '' : 'none';
            });
            this.slideActualDeclaracionNutrimental = idx;
        },

        numSlidesDeclaracionNutrimental()
        {
            return this.imagenes_declaracion_nutrimental.length;
        },

        obtener_imagen_declaracion_nutrimental(nombre)
        {
            const mapeoImagenes = {
                'Gel 100': 'Gel-100.png',
                'Gel 100 Caf 100': 'Gel-100-Caf-100.png',
                'Gel 160': 'Gel-160.png',
                'Solid C 160': 'Solid-C-160.png',
                'Solid 160': 'Solid-160.png',
                'Drink Mix 160': 'Drink-Mix-160.png',
                'Drink Mix 320': 'Drink-Mix-320.png',
                'Drink Mix 320 Caf 100': 'Drink-Mix-320-Caf-100.png'
            };
            return mapeoImagenes[nombre] || null;
        },
        checar_evento_activo(caracteristicas)
        {
          
            if(!caracteristicas || !Array.isArray(caracteristicas))
            {
                return false;
            }
            else
            {
                const evento = caracteristicas.find(c => c.CARACTERISTICA === 'Evento');
                return evento && evento.DETALLE && evento.DETALLE.trim() !== '';
            }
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
                    html: 'Por favor completa todos los campos del formulario antes de enviarlo.',
                    zIndex:9999,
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
                this.cerrar_modal_reserva();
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
        esSeccionCompleta(seccion) {
            return seccion.titulo && seccion.descripcion && seccion.imagen;
        },
        es_especial(seccion) {
            return seccion.titulo && seccion.titulo.toLowerCase().includes("la ciencia detrás del producto");
        },
        obtenerClaseColumna(numSecciones) {
            switch(numSecciones) {
                case 3:
                    return "col-lg-4 col-md-6 col-12 ";
                case 4:
                    return "col-lg-3 col-md-6 col-12 ";
                default:
                    return "col-lg-3 col-md-6 col-12 ";
            }
        },
        titulo_grid_drinkmix(secciones){
            if (!secciones || !Array.isArray(secciones)) return false;
    
            return secciones.some(seccion => {
                const titulo = seccion.titulo ? seccion.titulo.toLowerCase().trim() : '';
                return titulo === 'más facil de beber' || titulo === 'nuevo ingrediente';
            });
        },

        ir_a_tienda_categoria()
        {
            const categoria = this.obtener_categoria_producto; 
            if(categoria)
            {
                window.location.href = `../tienda?categoria=${categoria}`;
            }
        },

        scroll_a_seccion(id)
        {
            this.$nextTick(() => {
                const elemento = document.getElementById(id);
                if(elemento)
                {
                    const offset = -150; 
                    const elementPosition = elemento.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset + offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        }
    },

    watch:
    {
        detalle_ingredientes: function()
        {
            this.$nextTick(() =>
            {
                this.mostrarSlidePaquete(0);
            });
        },

        imagenes_declaracion_nutrimental: function()
        {
            this.$nextTick(() =>
            {
                this.mostrarSlideDeclaracionNutrimental(0);
            });
        },
        secciones_personalizadas:
        {
            handler()
            {
                this.$nextTick(() =>
                {
                    this.mostrarSlidePaquete(0);
                });
            },

            deep: true
        }
    }
});
