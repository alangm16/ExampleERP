let app = new Vue({
    el: '#vue-container',
    data: {
        products,
        global_public_repo,
        visible_products: [],
        filter_selected_btn: null,
    },
    mounted() {
        this.products = this.products.map((item) => {
            return {...item, ETIQUETAS: item.ETIQUETAS.toLowerCase().trim()};
        });
        this.visible_products = this.products;
        this.filter_selected_btn = document.getElementById('btn-all');
        this.filter_selected_btn.classList.add('btn-etiqueta-active');
    },
    methods: {
        filter: function (etiqueta, btn) {
            etiqueta = etiqueta.toLowerCase().trim();
            this.filter_selected_btn.classList.remove('btn-etiqueta-active');
            if (etiqueta == 'all') {
                this.visible_products = this.products;
            } else {
                this.visible_products = this.products.filter((item) => item.ETIQUETAS == etiqueta);
            }
            this.filter_selected_btn = document.getElementById(btn);
            this.filter_selected_btn.classList.add('btn-etiqueta-active');
        }
    },
});