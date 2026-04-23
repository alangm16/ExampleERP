axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vueBundle',
    components: {
        Pagination
    },
    data: {
        all: [],
        image: GLOBAL_PUBLIC_REPO,
        no_image: 'assets/media/clever/no-image.png',
        loading: true,
        pagina_actual: 1,
        per_page: 12,
        search: "",
        bundleName: "",
        bundlePrice: "",
        cursos: [],
        cursosFiltrados: [],
        webinars: [],
        webinarsFiltrados: [],
        selectOption: "all",
        bundleItems: [],
        bundleTotal: 0
    },
    computed: {
        paginar() {
            let startIndex = this.per_page * (this.pagina_actual - 1);
            let endIndex = startIndex + this.per_page;
            //$(".VuePagination").children('nav').addClass("d-flex flex-column align-items-end");
            return this.all.slice(startIndex, endIndex);
        }
    },
    mounted() {
        this.getCursosAndWebinars()
    },
    methods: {
        getCursosAndWebinars: async function () {
            let responseWeb = await axios.get(GLOBAL_APISERVER + "/private/webinars/buscar/");
            if (responseWeb.data.data) {
                this.webinars = responseWeb.data.data
            } else {
                alert("fail")
            }

            let responseCurso = await axios.get(GLOBAL_APISERVER + "/private/webinars/buscar/custom-cursos/");
            if (responseCurso.data.data) {
                this.cursos = responseCurso.data.data
            } else {
                alert("fail 2")
            }
            this.all = this.cursos.concat(this.webinars)
            this.searchCourses()

        },
        changeVistaCursos: function () {
            this.loading = true;
            this.all = []
            if (this.selectOption == "all") {
                this.all = this.cursosFiltrados.concat(this.webinarsFiltrados)
            } else if (this.selectOption == "webinars") {
                this.all = this.webinarsFiltrados
            } else {
                this.all = this.cursosFiltrados
            }
            this.loading = false;
            this.pagina_actual = 1;
        },
        addToBundle: function (course) {
            if (this.bundleItems.includes(course)) {
                this.throwAlert('warning', '¡Cuidado!', 'Este curso ya ha sido agregado...');
            } else {
                this.bundleItems.push(course);
                this.calculateTotal();
                toastr.success("Curso agregado");
                console.log(this.bundleItems)

            }
        },
        removeFromBundle(course) {
            this.bundleItems.splice(this.bundleItems.indexOf(course), 1);
            //toastr.success("Curso retirado");
            this.calculateTotal()
        },
        resetAll: function () {
            this.bundleItems = []
            this.bundleName = ""
            this.bundlePrice = ""
            this.bundleTotal = 0
        },
        calculateTotal: function () {
            this.bundleTotal = 0;
            this.bundleItems.forEach(element => {
                if (element.PAGO_MXN == null) {
                    this.bundleTotal += 0
                } else {
                    this.bundleTotal += parseFloat(element.PAGO_MXN)
                }
            });
        },
        submitBundle: async function () {
            if (this.bundleName == "" || this.bundlePrice == "" || this.bundleName == null || this.bundlePrice == null || !this.bundleItems.length) {
                this.throwAlert('warning', '¡Cuidado!', 'Tienes campos sin rellenar...');
            } else if (!/^\d+(\.\d+)?$/.test(this.bundlePrice)) {
                this.throwAlert('error', '¡Campo no valido!', 'El precio debe contener números solamente y no puede ser negativo...');

            } else {
                let CURSOS = []
                this.bundleItems.forEach((element, index) => {
                    CURSOS.push({
                        "ID_CURSO": this.cursos.includes(element) ? element.ID : null,
                        "ID_WEBINAR": this.webinars.includes(element) ? element.ID : null
                    })
                })
                let newBundle = {
                    "PAQUETE": {
                        "NOMBRE": this.bundleName,
                        "PRECIO": this.bundlePrice
                    },
                    CURSOS
                }
                let responseWeb = await axios.post(GLOBAL_APISERVER + "/private/webinars/paquete/", newBundle).then((result) => {
                    if (result.data.response == "success") {
                        this.throwAlert("success", '¡Éxito!', 'Se ha creado el paquete ' + this.bundleName)
                        this.resetAll()
                    } else {
                        this.throwAlert('error', '¡Error!', "Ha ocurrido un error");
                    }

                }).catch((err) => {
                    this.throwAlert('error', '¡Error!', "Ha ocurrido un error: " + err);
                });;

            }
        },
        searchCourses: function () {
            this.cursosFiltrados = this.cursos.filter((curso) => (curso.NOMBRE.toLowerCase().includes(this.search.toLowerCase())));
            this.webinarsFiltrados = this.webinars.filter((webinar) => (webinar.NOMBRE.toLowerCase().includes(this.search.toLowerCase())));
            this.changeVistaCursos()
        },
        throwAlert: function (type, title, text) {
            Swal.fire({
                icon: type,
                title: title,
                text: text
            })
        }
    }
});
