axios.defaults.headers.common['token'] = global_token; // for all requests
var app = new Vue({
    el: '#vue-app',
    data: {
        step: 1, // Controla el paso en el que estamos
        categories: [],
        selectedCategories: [],
        readingPreferences: [
            { label: "Cortos (menos de 300 palabras)", value: "1" },
            { label: "Intermedios (300-800 palabras)", value: "2" },
            { label: "Extensos (más de 800 palabras)", value: "3" }
        ],
        readingPreference: null,
        usuario: {}
    },
    mounted: function() {
        // Verificar si las variables de sesión ya están disponibles
        if (window.isBloguiSessionReady()) {
            this.getUser();
        } else {
            // Esperar a que las variables de sesión estén disponibles
            window.waitForBloguiSession(() => {
                this.getUser();
            });
        }

        this.fetchCategories();
    },
    methods: {
        async fetchCategories() {
            const res = await axios.get(`${global_apiserver}/public/blogui/categorias/getAll`);
            const allCategories = res.data.data.map(cat => cat);
            const otros = allCategories.find(cat => cat.NOMBRE === 'Otros');
            const sinOtros = allCategories.filter(cat => cat.NOMBRE !== 'Otros');
            this.categories = [...sinOtros, ...(otros ? [otros] : [])];
        },
        async getUser(){
            this.usuario = {
                ID: window.BLOGUI_USER_ID,
                EMAIL: window.BLOGUI_USER_EMAIL,
                NOMBRE: window.BLOGUI_USER?.NOMBRE || null,
                FOTO_PERFIL: window.BLOGUI_USER?.FOTO_PERFIL || null,
                BIOGRAFIA: window.BLOGUI_USER?.BIOGRAFIA || null,
                INSIGNIA: window.BLOGUI_USER?.INSIGNIA || null,
                LINK_EXTERNO: window.BLOGUI_USER?.LINK_EXTERNO || null
            };
        },
        toggleCategory(category) {
            const index = this.selectedCategories.indexOf(category);
            if (index > -1) {
                this.selectedCategories.splice(index, 1);
            } else {
                if (this.selectedCategories.length < 4) {
                    this.selectedCategories.push(category);
                }
            }
        },
        isDisabled(category) {
            return this.selectedCategories.length >= 4 && !this.selectedCategories.includes(category.ID);
        },        
        async nextStep() {
            if (this.step === 1 && this.selectedCategories.length > 0) {
                this.step = 2;
            } else if (this.step === 2 && this.readingPreference) {
                const post_data = {
                    "ID_USUARIO": this.usuario.ID,
                    "CATEGORIAS": this.selectedCategories,
                    "PREFERENCIA": this.readingPreference
                };
                const res = await axios.post(`${global_apiserver}/public/blogui/create_preference_categories`, post_data);
                if(res.data.response === 'success'){
                    Swal.fire({
                        title: '<strong>¡Éxito!</strong>',
                        html: '<p class="swal-tamano-texto">Se guardaron con éxito tus categorías de interés</p>',
                        icon: 'success',
                        toast: true,
                        position: 'top-right',
                        showConfirmButton: false,
                        timer: 3000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-content',
                        },
                    });
                    setTimeout(() => {
                        let redirectTo = globalThis.page_to || './inicio';
                        if (redirectTo && !redirectTo.startsWith('http') && !redirectTo.startsWith('./') && !redirectTo.startsWith('/')) {
                            redirectTo = './' + redirectTo;
                        }
                        if (redirectTo && redirectTo.startsWith('http')) {
                            window.location.href = redirectTo;
                        } else {
                            window.location.replace(redirectTo);
                        }
                    }, 1000);
                } else {
                    Swal.fire({
                        title: '<strong>Error</strong>',
                        html: '<p class="swal-tamano-texto">' + (res.data.message || 'No se pudieron guardar las categorías') + '</p>',
                        icon: 'error',
                        toast: true,
                        position: 'top-right',
                        showConfirmButton: false,
                        timer: 5000,
                        customClass: {
                            popup: 'swal2-custom-popup',
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-content',
                        },
                    });
                }
            } else {
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p class="swal-tamano-texto">Selecciona al menos una opción antes de continuar</p>',
                    icon: 'error',
                    toast: true,
                    position: 'top-right',
                    showConfirmButton: false,
                    timer: 5000,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-content',
                    },
                });
            }
        },
        omitir() {
            Swal.fire({
                title: '<strong>Recordatorio</strong>',
                html: '<p class="swal-tamano-texto">Te recordaremos en tu siguiente inicio de sesión</p>',
                icon: 'info',
                toast: true,
                position: 'top-right',
                showConfirmButton: false,
                timer: 3000,
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-content',
                },
            });
            setTimeout(() => {
                let redirectTo = globalThis.page_to || './inicio';
                if (redirectTo && !redirectTo.startsWith('http') && !redirectTo.startsWith('./') && !redirectTo.startsWith('/')) {
                    redirectTo = './' + redirectTo;
                }
                if (redirectTo && redirectTo.startsWith('http')) {
                    window.location.href = redirectTo;
                } else {
                    window.location.replace(redirectTo);
                }
            }, 1000);
        },
        prevStep() {
            if (this.step > 1) {
                this.step--; // Regresa al paso anterior
            }
        },
        selectReadingPreference(value) {
            this.readingPreference = value;
        }
    }
});
