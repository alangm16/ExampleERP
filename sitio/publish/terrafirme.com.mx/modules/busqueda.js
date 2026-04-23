axios.defaults.headers.common['token'] = global_token;

const newVue = new Vue({
    el: '#vue-content',
    data: {
        filters: {
            categoria: '',
            tipo: '',
            precio_min: '',
            precio_max: '',
            address: ''
        },
        categorias: [
            { value: '', text: 'Todas' },
            { value: 'Venta', text: 'Venta' },
            { value: 'Renta', text: 'Renta' },
        ],
        tipos: [
            { value: '', text: 'Todos' },
            { value: 'Departamento', text: 'Departamento' },
            { value: 'Casa', text: 'Casa' },
            { value: 'Local', text: 'Local' },
            { value: 'Oficina', text: 'Oficina' },
            { value: 'Terreno', text: 'Terreno' },
            { value: 'Bodega', text: 'Bodega' },
            { value: 'Preventa', text: 'Preventa' },
        ], 
        data_map: {
            lat: 0,
            lng: 0,
            cat: '',
            tip: '',
            min: '',
            max: '',
            dir: '',
        },
        searchBox: {},
        markers: [],
        map: {},
        propiedades: [],
        propiedades_vistas: [],
        orden: {},
        loading: false,
        page: 1,
        pages: [],
        tam_page: 15,
        email_contacto: '',
    },
    watch: {
        filters: {
            handler() {
                // console.log(this.filters);
            },
            deep: true,
        },
        page: {
            handler() {
                this.propiedades_vistas = [];
                this.loading = true;
                setTimeout(() => {
                    this.propiedades_vistas = this.propiedades.slice((this.page - 1) * this.tam_page, this.page * this.tam_page);
                    this.reloadCarousel();
                    this.loading = false;
                }, 10);
            }
        }
    },
    mounted() {
        this.addEvents();
        this.formatInputs();
        // this.initMap();
        // this.searchBoxInit();
        this.obtenerPropiedades(this.data_map.lat, this.data_map.lng);
        this.checkFavoritos();

    },
    methods: {
        checkFavoritos(){
            let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
            console.log(favoritosID);
            if (favoritosID.length > 0) {
              favoritosID.forEach((item) => {
                setTimeout(() => {
                  // console.log(item);
                  if (document.getElementById("liked_" + item) != null) {
                    document.getElementById("liked_" + item).classList.add("liked");
                  }
                }, 500);
                
              });
            } 

        },
        btn_add_favoritos(_id){
            console.log(_id);
            let aux = this.propiedades;
            let favoritos = JSON.parse(localStorage.getItem("favoritos"));
            let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
            if (favoritos === null) {
              favoritos = [];
            }
            if (favoritosID === null) {
              favoritosID = [];
            }
            if (!inArray(_id, favoritosID)) {
              aux.forEach((item) => {
                if (String(item.ID) === String(_id)) {
                  let element = {
                    id: item.ID,
                    image: item.IMAGEN,
                    name: item.NOMBRE,
                    price: item.PRECIO,
                  };
                  favoritosID.push(_id);
                  localStorage.setItem("favoritosID", JSON.stringify(favoritosID));
                  favoritos.push(element);
                  localStorage.setItem("favoritos", JSON.stringify(favoritos));
                }
              });
            } else {
              let auxFavoritosID = [];
              let auxFavoritos = [];
              console.log(_id)
              favoritosID.forEach(item =>{
                if (item !== _id) {
                  auxFavoritosID.push(item);
                }
              })
              favoritos.forEach(item =>{
                if (String(item.id) !== String(_id)) {
                  auxFavoritos.push(item);
                }
              })
              localStorage.setItem("favoritosID", JSON.stringify(auxFavoritosID));
              localStorage.setItem("favoritos", JSON.stringify(auxFavoritos));
            }
           window.location.reload();
            

        },
        formatInputs() {
           // console.log(global_request_map);

            const { cat: categoria, tip: tipo, min: precio_min, max: precio_max, dir, lat, lng } = global_request_map;
            // busqueda de categoria y tipo
            const categoriaSelect = this.categorias.find(cat => cat.value.toLowerCase() === categoria.toLowerCase());
            const tipoSelect = this.tipos.find(tip => tip.value.toLowerCase() === tipo.toLowerCase());

            // inputs
            this.filters.categoria = categoriaSelect ? categoriaSelect.value : '';
            this.filters.tipo = tipoSelect ? tipoSelect.value : '';
            this.filters.precio_min = (precio_min && isFinite(precio_min)) ? precio_min : '';
            this.filters.precio_max = (precio_max && isFinite(precio_max)) ? precio_max : '';

            $('#minPrecio').val(new Intl.NumberFormat("es-MX").format(this.filters.precio_min));
            $('#maxPrecio').val(new Intl.NumberFormat("es-MX").format(this.filters.precio_max));

            this.filters.address = dir;

            // data para el mapa
            if (lng != 0 && lat != 0) {
                this.data_map.lng = parseFloat(global_request_map.lng);
                this.data_map.lat = parseFloat(global_request_map.lat);
            } else {
                this.data_map.lat = 20.588547557008045,
                    this.data_map.lng = -100.39185330151368
            }

        },
        addEvents() {
            $('#selectCategoria').change((e) => {
                this.filters.categoria = e.target.value;
            });
            $('#selectTipo').change((e) => {
                this.filters.tipo = e.target.value;
            });
            $('#pac-input').on('input propertychange', (e) => {
                this.filters.address = e.target.value;
            });

            $('#minPrecio').on('input propertychange', (e) => {
                this.filters.precio_min = e.target.value.replaceAll(',', '');
            });

            $('#maxPrecio').on('input propertychange', (e) => {
                this.filters.precio_max = e.target.value.replaceAll(',', '');
            });

            $("#minPrecio").on({
                "focus": function (event) {
                    $(event.target).select();
                },
                "keyup": function (event) {
                    $(event.target).val(function (index, value) {
                        return value.replace(/\D/g, "")
                            .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
                    });
                }
            });

            $("#maxPrecio").on({
                "focus": function (event) {
                    $(event.target).select();
                },
                "keyup": function (event) {
                    $(event.target).val(function (index, value) {
                        return value.replace(/\D/g, "")
                            .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
                    });
                }
            });

        },
        // initMap() {
        //     const mapElement = document.getElementById('map');
        //     this.map = new google.maps.Map(mapElement, {
        //         center: {
        //             lat: this.data_map.lat,
        //             lng: this.data_map.lng,
        //         },
        //         zoom: 12,
        //         mapTypeId: "roadmap",
        //     });
        // },
        OrdenMayor: function(orden) {
        
            if(orden=='mayor'){
                this.orden='mayor';    
            }else{
            this.orden='menor';    
            }
            this.obtenerPropiedades(this.data_map.lat,this.data_map.lng);
        },
        searchBoxInit() {
            const input = document.getElementById("pac-input");
            this.searchBox = new google.maps.places.SearchBox(input);

            // this.map.addListener("bounds_changed", () => {
            //     this.searchBox.setBounds(this.map.getBounds());
            // });
            this.searchBox.addListener("places_changed", () => {
                const places = this.searchBox.getPlaces();
                this.filters.address = $('#pac-input').val();

                if (places.length === 0) return;

                const place = places[0];
                this.data_map.lat = place.geometry.location.lat();
                this.data_map.lng = place.geometry.location.lng();
            });
        },
        setNullMarkers() {
            this.markers.forEach(marker => {
                marker.setMap(null);
            });
        },
        async obtenerPropiedades(lat, lng) {
            this.loading = true;
            this.propiedades = [];
            let address= this.filters.address.trim();
            const data = { lat: `${lat}`, lng: `${lng}`, filtros: [] };
            if (this.filters.address.length > 0) {
                data.filtros.push({
                    tipo: 'general', condicion: 'like',
                    llave: 'NOMBRE', valor: address,
                });
            }
            if (this.filters.categoria !== '') {
                data.filtros.push({
                    tipo: 'general', condicion: 'equal',
                    llave: 'CATEGORIA', valor: this.filters.categoria
                });
            }
            if (this.filters.tipo !== '') {
                data.filtros.push({
                    tipo: 'especifica', condicion: 'equal',
                    llave: 'tipo-propiedad', valor: this.filters.tipo
                });
            }
            if (this.filters.precio_min !== '' && this.filters.precio_max !== '') {
                data.filtros.push({
                    tipo: 'general', condicion: 'between',
                    llave: 'PRECIO_FLOAT', valor: [this.filters.precio_min, this.filters.precio_max]
                });
            } else if(this.filters.precio_min !== '') {
                data.filtros.push({
                    tipo:'general', condicion: '>=',
                    llave: 'PRECIO_FLOAT', valor: this.filters.precio_min
                });
            } else if(this.filters.precio_max !== '') {
                data.filtros.push({
                    tipo:'general', condicion: '<=',
                    llave: 'PRECIO_FLOAT', valor: this.filters.precio_max
                });
            }
            // console.log(data);

            const respPropiedades = await axios.post(
                `${global_apiserver}/public/ecommerce/busqueda/propiedades/?orden=`+ this.orden,
                JSON.stringify(data)
            );
           // console.log(respPropiedades);
            this.loading = false;
            if (respPropiedades.data.data.length > 0) {
                this.propiedades = respPropiedades.data.data.map(this.mapPropiedad);
            }
            this.page = 1;
            this.pages.length = Math.ceil(this.propiedades.length / this.tam_page);
            this.propiedades_vistas = this.propiedades.slice((this.page - 1) * this.tam_page, this.page * this.tam_page);
            this.reloadCarousel();
            this.checkFavoritos();

        },
        mapPropiedad(propiedad) {
            const dorm = propiedad.CARACTERISTICAS['num-dormitorios']?.VALOR || '';
            const banios = propiedad.CARACTERISTICAS['num-banhios']?.VALOR || '';
            const area = propiedad.CARACTERISTICAS['m2-construido']?.VALOR || '';
            propiedad.FOTOS = propiedad.FOTOS.map(foto => foto.IMAGEN);

            if (propiedad.FOTOS.length > 4) propiedad.FOTOS.splice(4, propiedad.FOTOS.length);

            return {
                IMAGEN: propiedad.IMAGEN,
                PRECIO: propiedad.PRECIO,
                CATEGORIA: propiedad.CATEGORIA,
                NOMBRE: propiedad.NOMBRE,
                DORM: dorm,
                BANIOS: banios,
                AREA: area,
                FOTOS: propiedad.FOTOS,
                PERMALINK: propiedad.PERMALINK,
                ID: propiedad.ID_PRODUCTO
            };
        },
        reloadCarousel() {
            setTimeout(() => {
                $('.listing-carousel').trigger('initialize.owl.carousel');
                $('.listing-carousel').trigger('initialized.owl.carousel');

                $('.listing-carousel').trigger('refresh.owl.carousel');
                $('.listing-carousel').trigger('resize.owl.carousel');
                $('.listing-carousel').trigger('resized.owl.carousel');
                $('.listing-carousel').trigger('refreshed.owl.carousel');
                $('.listing-carousel').trigger('changed.owl.carousel');

                $('.listing-carousel').owlCarousel({
                    autoPlay: false,
                    navigation: true,
                    slideSpeed: 800,
                    items: 1,
                    itemsDesktop: [1239, 1],
                    itemsTablet: [991, 1],
                    itemsMobile: [767, 1]
                });
                $('.owl-next, .owl-prev').on("click", function (e) {
                    e.preventDefault();
                });
                $(".compare-button.with-tip, .like-icon.with-tip, .widget-button.with-tip").each(function () {
                    $(this).on('click', function (e) {
                        e.preventDefault();
                    });
                    var tipContent = $(this).attr('data-tip-content');
                    $(this).append('<div class="tip-content">' + tipContent + '</div>');
                });
            }, 10);
        },
        async sendMail() {
           // console.log(this.email_contacto);
            let mensaje = `Me gustaría recibir información de sus propiedades.<br>`;
            mensaje += (this.filters.address !== '') ? `- Lugar: ${this.filters.address}<br>` : '';
            mensaje += (this.filters.categoria !== '') ? `- Categoria: ${this.filters.categoria}<br>` : '';
            mensaje += (this.filters.tipo !== '') ? `- Tipo: ${this.filters.tipo}<br>` : '';
            mensaje += (this.filters.precio_min !== '') ? `- Precio minimo: $ ${this.filters.precio_min}<br>` : '';
            mensaje += (this.filters.precio_max !== '') ? `- Precio maximo: $ ${this.filters.precio_max}<br>` : '';
          //  console.log(mensaje);
            let url = `${global_apiserver}/public/website/sendmail/?`;
            url += `nombre=&`
            url += `apellidos=&`
            url += `celular=&`
            url += `correo=${this.email_contacto}&`;
            url += `mensaje=${mensaje}`;
            const respMail = await axios.get(url);
            if (respMail.data.response === 'ok') {
                Swal.fire({ icon: 'info', title: '¡Excelente!', text: 'Gracias por contactarnos, te mantendremos informados.' })
            } else {
                Swal.fire({ icon: 'error', title: '¡Algo salió mal!', text: 'Por favor, intente más tarde.' })
            }
        },
    }
});
