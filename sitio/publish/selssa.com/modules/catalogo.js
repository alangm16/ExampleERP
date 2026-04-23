axios.defaults.headers.common['token'] = global_token

var app = new Vue({
    el: '#app',
    data: {
        global_public_repo,
        products: [],
        products_filtered: [],
        categories: [],
        categories_filtered: [],
        search: '',
    },
    async mounted() {
        await this.getProducts()
    },
    methods: {
        async getProducts() {
            const response = await axios.get(`${global_apiserver}/public/ecommerce/buscar/`)
            this.products = response.data.data
            this.products_filtered = response.data.data
            this.getCategories()
        },
        getCategories() {
            this.products.forEach(product => {
                if (this.categories.indexOf(product.CATEGORIA) === -1) {
                    this.categories.push(product.CATEGORIA)
                }
            })
        },
        filterByCategory(category) {
            const indexOfCategory = this.categories_filtered.indexOf(category)
            if (indexOfCategory === -1) {
                this.categories_filtered.push(category)
            } else {
                this.categories_filtered.splice(indexOfCategory, 1)
            }
            this.filterProducts()
        },
        filterProducts() {
            this.products_filtered = this.products.filter(product => {
                return (
                    (
                        !this.categories_filtered.length ||
                        this.categories_filtered.indexOf(product.CATEGORIA) !== -1
                    ) &&
                    (
                        !this.search ||
                        (
                            product.NOMBRE.toLowerCase().includes(this.search.toLowerCase()) ||
                            product.CATEGORIA.toLowerCase().includes(this.search.toLowerCase())
                        )
                    )
                )
            })
        },
        clearFilters() {
            this.products_filtered = this.products
            this.categories_filtered = []
            this.search = ''
            const checkboxes = document.querySelectorAll('.custom-control-input')
            checkboxes.forEach(checkbox => {
                checkbox.checked = false
            })
        },
    },
})
