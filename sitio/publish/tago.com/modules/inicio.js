let app = new Vue({
    el: '#vue-container',
    data: {
        global_public_repo,
        products,
        products_filtered: [],
        categories: [],
        tags: [],
    },
    mounted() {
        this.products_filtered = this.products;
        this.getCategoriesAndTags();
        
    },
    methods: {
        getCategoriesAndTags() {
            this.products.forEach(product => {
                    if (this.categories.indexOf(product.CATEGORIA) === -1) {
                        this.categories.push(product.CATEGORIA)
                    }
                    product.ETIQUETAS.split(',').forEach(tag => {
                        if (this.tags.indexOf(tag) === -1) {
                            this.tags.push(tag.trim())
                        }
                    })
            })
        },

        addProductoCarrito(producto)
        {
            let numProductosEnCarrito = parseInt(localStorage.getItem("numProductos"));
            let totalEnCarrito = parseFloat(localStorage.getItem("total"));
            let productosEnCarrito = JSON.parse(localStorage.getItem("productos"));

            numProductosEnCarrito += 1;
            totalEnCarrito += parseFloat(producto.PRECIO_FLOAT);

            let productoAgregado = false;
            let productoExiste = productosEnCarrito.find(function(item) {
                return item.SKU === producto.SKU;
            });

            if (productoExiste) 
            {
                productoAgregado = productosEnCarrito.find(function(item, index) {
                    if (item.SKU === productoExiste.SKU) {
                        if(parseInt(item.EXISTENCIAS) > parseInt(item.CANTIDAD))
                        {
                            productoExiste.CANTIDAD++;
                            productosEnCarrito[index] = productoExiste;
                            return true;
                        }
                        else
                        {
                            return false;
                        }
                    }
                });
            }
            else 
            {
                producto.CANTIDAD = 1;
                productosEnCarrito.push(producto);
                productoAgregado = true;
            }

            if(productoAgregado)
            {
                appCarrito.$root.$data.numProductos = numProductosEnCarrito;
                appCarrito.$root.$data.total = totalEnCarrito;
                appCarrito.$root.$data.productos = productosEnCarrito;

                localStorage.setItem("numProductos", numProductosEnCarrito);
                localStorage.setItem("total", totalEnCarrito);
                localStorage.setItem("productos", JSON.stringify(productosEnCarrito)); 
                Swal.fire({
                    title: producto.NOMBRE,
                    text: '¡Producto agregado correctamente!',
                    imageUrl: global_public_repo + "/" + producto.IMAGEN,
                    imageWidth: 45,
                    imageHeight: 45,
                    showConfirmButton: false,
                    position: 'bottom-end',
                    timer: 1000,
                    animation: true,
                    customClass: 'swal-small',
                  });
            }
            else
            {
                Swal.fire({
                    icon: "error",
                    text: 'Máximo de este producto alcanzado',
                    showConfirmButton: false,
                    position: 'bottom-end',
                    timer: 2000,
                    animation: true,
                    customClass: 'swal-small',
                });
            }


        },
    },
});