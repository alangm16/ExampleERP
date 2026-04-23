axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content-carrito',
    data: {
        numProductos: 0,
        total: 0.00,
        total_descuento: 0.00,
        productos: [],
        nProdDiferenciaExis: 0,
        cuponNombre: "",
        cuponMsg: "",
        cupon: { TIPO: "cantidad", VALOR: 0 },
        cuponActivo: false,
        MINIMO_COMPRA: 0.00,
        costosEnvio: [],
        costosEnvioFiltrados: [],
        envioSelect: '',
        costoEnvio: {},
    },
    watch: {
      envioSelect: {
        handler(newValue, _oldValue) {
          this.costoEnvio = this.costosEnvio.find(elem => {
            if(elem.ID == this.envioSelect){
              return elem.COSTO_ENVIO;
            }
          });
          localStorage.setItem("costo_envio_tago", JSON.stringify(this.costoEnvio));
        },
      },
    },
    mounted: async function()
    {
      this.cargarVerificarCarrito();
    },
    methods: {
      cargarVerificarCarrito: async function(){
        let th = this;
        this.productos = JSON.parse(localStorage.getItem("productos"));
        for (let producto of this.productos)
        {
          producto.EXISTENCIAS = 0;
          let response = await axios.get(`${global_apiserver}/public/ecommerce/producto/?permalink=${producto.ID}`);
          let productoBD = response.data.data;
      
          producto.EXISTENCIAS = parseInt(productoBD.EXISTENCIAS);
          producto.PRECIO_FLOAT = productoBD.PRECIO_FLOAT;
          if (parseInt(productoBD.EXISTENCIAS) < parseInt(producto.CANTIDAD)) {
            this.nProdDiferenciaExis++;
            producto.CANTIDAD = productoBD.EXISTENCIAS;
            producto.EXISTENCIAS = 0;
          }
      
          this.numProductos += parseInt(producto.CANTIDAD);
          this.total += parseInt(producto.CANTIDAD) * parseFloat(producto.PRECIO_FLOAT);

          let respCaracteristicas = await axios.get(`${global_apiserver}/public/ecommerce/producto/car-val/?producto=${producto.ID}`);
          let caracteristicas = respCaracteristicas.data.data;

          producto.CONTENIDO = caracteristicas["contenido"].VALOR;
          producto.TIEMPO = caracteristicas["tiempo-preparacion"].VALOR;
        }
        
        let cuponTagoTemp = JSON.parse(localStorage.getItem("cupon_tago"));
        if (cuponTagoTemp != null) {
          this.cuponNombre = cuponTagoTemp.CUPON;
          await this.buscarCupon();
        }

        this.actualizarCarrito();
        this.obtenerCostosEnvio();
        
        if(this.nProdDiferenciaExis > 0)
        {
          this.crearAlertaAdvertencia(this.nProdDiferenciaExis + ' productos han cambiado en el inventario por una venta en el último segundo, revisa tu pedido');
        }
      },

      addItemCarrito: async function(producto)
      {
        await this.refrescarProducto(producto);
        if(parseInt(producto.EXISTENCIAS) > parseInt(producto.CANTIDAD))
        {
          producto.CANTIDAD++;
          this.numProductos++;
          this.total += parseFloat(producto.PRECIO_FLOAT);
        }
        else
        {
          producto.CANTIDAD = producto.EXISTENCIAS;
          this.crearAlertaAdvertencia("Existencias del producto insuficientes");
        }
        this.comprobarCostoEnvio();
        this.actualizarCarrito();
        if (this.cupon.VALOR != 0) {
          this.calcularDescuento();
        }
      },

      subItemCarrito: async function(producto)
      {
        await this.refrescarProducto(producto);
        if(parseInt(producto.CANTIDAD) > 1)
        {
          producto.CANTIDAD--;
          this.numProductos--
          this.total -= parseFloat(producto.PRECIO_FLOAT);
        }
        else
          this.crearAlertaAdvertencia("Debes llevar al menos una pieza");
        this.comprobarCostoEnvio();
        this.actualizarCarrito();
        if (this.cupon.VALOR != 0) {
          this.calcularDescuento();
        }
      },

      quitarProductoCarrito: async function(producto)
      {
        this.productos = this.productos.filter(function(p) {
          return p.ID != producto.ID;
        });

        this.recalcularResumen();
        this.actualizarCarrito();
        this.calcularDescuento();
      },

      validarCantidadProducto: async function(producto)
      {
        if(isNaN(producto.CANTIDAD) || producto.CANTIDAD < 1)
        {
          producto.CANTIDAD = 1;
        }
        await this.refrescarProducto(producto);

        if(parseInt(producto.EXISTENCIAS) < parseInt(producto.CANTIDAD))
        {
          producto.CANTIDAD = producto.EXISTENCIAS;
          this.crearAlertaAdvertencia("Existencias del producto insuficientes");
        }

        this.recalcularResumen();
        this.actualizarCarrito();
      },

      quitarSigno: function(producto)
      {
        producto.CANTIDAD = parseInt(producto.CANTIDAD.toString().replace('-',''));
      },

      actualizarCarrito: async function () {
        appCarrito.$root.$data.numProductos = this.numProductos;
        appCarrito.$root.$data.total = parseFloat(this.total).toFixed(2);
        appCarrito.$root.$data.productos = this.productos;

        localStorage.setItem("numProductos", this.numProductos);
        localStorage.setItem("total", parseFloat(this.total).toFixed(2));
        localStorage.setItem("productos", JSON.stringify(this.productos)); 

        if (this.cupon.VALOR != 0) {
          const descuento = {
            "total": parseFloat(this.total_descuento).toFixed(2),
            "tipo": this.cupon.TIPO,
            "valor": this.cupon.VALOR
          }
          appCarrito.$root.$data.descuento = descuento;
          localStorage.setItem("descuento",  JSON.stringify(descuento));
        }
      },

      refrescarProducto: async function(producto)
      {
        let response = await axios.get(`${global_apiserver}/public/ecommerce/producto/?permalink=${producto.ID}`);
        let productoBD = response.data.data;
        producto.EXISTENCIAS = productoBD.EXISTENCIAS;
        producto.PRECIO_FLOAT = productoBD.PRECIO_FLOAT;
      },

      recalcularResumen: function()
      {
        this.numProductos = 0;
        this.total = 0.0;
        for (let i = 0; i < this.productos.length; i++)
        {
          this.numProductos += parseInt(this.productos[i].CANTIDAD);
          this.total += (parseInt(this.productos[i].CANTIDAD) * parseFloat(this.productos[i].PRECIO_FLOAT));
        }
      },

      crearAlertaAdvertencia: function(texto)
      {
        Swal.fire({
          icon: "warning",
          text: texto,
          showConfirmButton: false,
          position: 'bottom-end',
          timer: 2000,
          animation: true,
          customClass: 'swal-small',
        });
      },

      realizarPedido: function()
      {
        this.numProductos = 0;
        this.total = 0.0;
        this.productos = [];

        localStorage.removeItem("numProductos");
        localStorage.removeItem("total");
        localStorage.removeItem("productos");

        appCarrito.$root.$data.numProductos = this.numProductos;
        appCarrito.$root.$data.total = parseFloat(this.total).toFixed(2);
        appCarrito.$root.$data.productos = this.productos;

        localStorage.setItem("numProductos", this.numProductos);
        localStorage.setItem("total", parseFloat(this.total).toFixed(2));
        localStorage.setItem("productos", JSON.stringify(this.productos)); 

        Swal.fire({
            icon: "success",
            text: "¡Buen trabajo!",
            showConfirmButton: false,
            position: 'bottom-end',
            timer: 2000,
            animation: true,
            customClass: 'swal-small',
        });
      },
      calcularDescuento: function () {
        if (this.total <= parseFloat(this.MINIMO_COMPRA)) {
          this.cuponMsg = "No cumple con el mínimo de compra para el descuento";
          this.cuponActivo = false;
          this.total_descuento = 0.00;
          return;
        }
        if (this.cupon.TIPO === "cantidad") {
          this.total_descuento = this.total - parseFloat(this.cupon.VALOR);
        } else {
          let porcentaje = parseFloat(this.cupon.VALOR) / 100 * this.total;
          this.total_descuento = this.total - porcentaje;
        }
        localStorage.setItem("cupon_tago", JSON.stringify(this.cupon));
        this.cuponMsg = "¡Cupón aplicado!";
        this.cuponActivo = true;
        this.actualizarCarrito();
      },
      buscarCupon: function () {
        axios
          .get(global_apiserver + '/public/ecommerce/cupon/?cupon=' + this.cuponNombre)
          .then(response => {
            if (response.data.response === "success") {
              let cupon = response.data.data;
              this.cupon.CUPON = cupon.CUPON;
              this.cupon.TIPO = cupon.TIPO;
              this.cupon.VALOR = cupon.VALOR;
              this.MINIMO_COMPRA = cupon.MINIMO_COMPRA;
              this.calcularDescuento()
          } else {
            if (response.data.response === "warning") {
              this.cuponMsg = response.data.message;
            } else {
              this.cuponMsg = "Verifica el nombre del cupón";
            }
          }
        })
        .catch(function (error) {
          console.log(error);
        })
      },
      cancelarCupon() {
        this.cuponActivo = false;
        this.cuponNombre = "";
        this.cuponMsg = "";
        this.cupon = {TIPO:"cantidad", VALOR: 0};
        this.actualizarCarrito();
      },
      async obtenerCostosEnvio () {
        let response = await axios.get(`${global_apiserver}/public/ecommerce/costos-envio/`);
        
        if (response.data.response == 'success') {
          this.costosEnvio = response.data.data;
          this.filtrarCostosEnvio();
        }
      },
      filtrarCostosEnvio () {
        this.costosEnvioFiltrados = this.costosEnvio.filter(elem => {
          return elem.MIN <= this.numProductos && (elem.MAX >= this.numProductos || elem.MAX == null);
        });
        
        if (localStorage.getItem("costo_envio_tago") != null && localStorage.getItem("costo_envio_tago") != "undefined") {
          console.log("Hola");
          let costoEnvioTemp = JSON.parse(localStorage.getItem("costo_envio_tago"));
          this.envioSelect = costoEnvioTemp.ID;
        }
      },
      comprobarCostoEnvio () {
        if (!(this.envioSelect == '')) {
          if (!(this.costoEnvio.MIN <= this.numProductos && (this.costoEnvio.MAX >= this.numProductos || this.costoEnvio.MAX == null))) {
            localStorage.removeItem("costo_envio_tago");
            this.envioSelect = '';
            this.costoEnvio = {};
          }
        }
        this.costosEnvioFiltrados = [];
        this.filtrarCostosEnvio();
      },
      enviarCheckout () {
        if (Object.keys(this.costoEnvio).length === 0) {
          Swal.fire({
            icon: "warning",
            text: "Elije un costo de envío",
            showConfirmButton: true,
            animation: true,
            customClass: 'swal-small',
          });
        } else {
          window.location.href = "./checkout";
        }
      },
    }
});