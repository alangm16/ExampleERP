let app = new Vue({
    el: '#vue-container',
    data: {
        global_public_repo,
        products,
        products_filtered: [],
        categories: [],
        category_selected: '',
        min_price: '',
        max_price: '',
        tags: [],
        tag_selected: '',
        search: '',
        order_by: '',
    },
    mounted() {
        this.products_filtered = this.products
        this.getCategoriesAndTags()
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
        filterByCategory(category) {
            this.category_selected = category
            this.filter()
        },
        filterByTag(tag) {
            this.tag_selected = tag
            this.filter()
        },
        filter() {
            this.products_filtered = this.products.filter(product => {
                return (
                    (
                        product.ETIQUETAS.includes(this.tag_selected) ||
                        this.tag_selected === ''
                    ) &&
                    (
                        product.CATEGORIA === this.category_selected ||
                        this.category_selected === ''
                    ) &&
                    (
                        this.search === '' ||
                        (
                            product.NOMBRE.toLowerCase().includes(this.search.toLowerCase()) ||
                            product.DESCRIPCION.toLowerCase().includes(this.search.toLowerCase())
                        )
                    ) &&
                    (
                        (
                            this.min_price === '' && this.max_price === ''
                        ) ||
                        (
                            this.min_price !== '' && this.max_price === '' && product.PRECIO >= this.min_price
                        ) ||
                        (
                            this.min_price === '' && this.max_price !== '' && product.PRECIO <= this.max_price
                        ) ||
                        (
                            this.min_price !== '' && this.max_price !== '' && product.PRECIO >= this.min_price && product.PRECIO <= this.max_price
                        )
                    )
                )
            })
            if (this.order_by === 'asc') {
                this.products_filtered.sort((a, b) => {
                    return a.PRECIO - b.PRECIO
                })
            }
            if (this.order_by === 'desc') {
                this.products_filtered.sort((a, b) => {
                    return a.PRECIO + b.PRECIO
                })
            }
        },
        clear() {
            this.products_filtered = this.products
            this.category_selected = ''
            this.search = ''
            this.min_price = ''
            this.max_price = ''
            this.tag_selected = ''
            this.order_by = ''
        },
    },
});