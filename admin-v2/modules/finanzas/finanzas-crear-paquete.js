axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#app',
    data: {
        projects: [],
        project_id: '',
        amount: 0,
        start_date: '',
        concept: '',
        is_undefined: false,
        months: 0,
    },
    async mounted () {
        await this.getProjects()
        $('#clevercloud-loading').hide()
    },
    methods: {
        async getProjects() {
            const response = await axios.get(`${GLOBAL_APISERVER}/private/finanzas/proyectos/get_all/`)
            this.projects = response.data.data
        },
        async createPackage(option) {
            if (!this.validateInputs()) {
                await Swal.fire({
                    title: 'Error',
                    text: 'Por favor, llene todos los campos correctamente',
                    icon: 'error',
                    confirmButtonText: 'Ok'
                })
                return
            }
            let date = this.start_date.split('-')
            let post_data = {
                ID_PROYECTO: this.project_id,
                MONTO: this.amount,
                DIA: parseInt(date[2]),
                MES: parseInt(date[1]),
                ANIO: parseInt(date[0]),
                CONCEPTO: this.concept,
            }
            if (this.is_undefined) {
                post_data.INDEFINIDO = 1
            } else {
                post_data.INDEFINIDO = 0
                post_data.TOTAL_COBROS = this.months
            }
            const response = await axios.post(`${GLOBAL_APISERVER}/private/finanzas/cobros/insert/`, post_data)
            if (response.data.response == 'success') {
                await Swal.fire({
                    title: 'Exito',
                    text: 'Se ha creado el paquete correctamente',
                    icon: 'success',
                    confirmButtonText: 'Ok'
                })
                this.options(option)
            } else {
                await Swal.fire({
                    title: 'Error',
                    text: response.data.message,
                    icon: 'error',
                    confirmButtonText: 'Ok'
                })
            }
        },
        validateInputs() {
            return (
                this.project_id !== '' &&
                this.amount > 0 &&
                this.start_date !== '' &&
                (
                    this.is_undefined ||
                    (
                        !this.is_undefined &&
                        this.months > 0
                    )
                )
            )
        },
        options (option) {
            if (option === 2) {
                return location.href = './?view=finanzas-crear-paquete&menu=finanzas-crear-paquete'
            }
            if (option === 3) {
                return location.href = './?view=finanzas-paquetes&menu=finanzas-paquetes'
            }
        }
    },
})