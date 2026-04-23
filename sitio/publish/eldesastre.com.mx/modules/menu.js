let app = new Vue({
	el: '#vue-content',
	data: {
		menu,
		categorias,
		global_public_repo,
		visible_menu: [],
		filter_selected_btn: null,
	},
	methods: {
		filter: function(categoria) {
			console.log(`categoria-${categoria}`);
			if(categoria == 'all')
				this.visible_menu = this.menu
			else
				this.visible_menu = this.menu.filter(item => item.CATEGORIA == categoria)

			this.filter_selected_btn.classList.remove('active')
			this.filter_selected_btn = document.getElementById(`categoria-${categoria}`)
			this.filter_selected_btn.classList.add('active')
		}
	},
	mounted() {
		this.visible_menu = this.menu

		this.filter_selected_btn = document.createElement('a')
		this.filter_selected_btn.classList.add('nav-item')
		this.filter_selected_btn.classList.add('nav-link')
		this.filter_selected_btn.classList.add('active')
		this.filter_selected_btn.innerHTML = '<b>Todos</b>'
		this.filter_selected_btn.id = 'categoria-all'
		this.filter_selected_btn.addEventListener('click', () => this.filter('all'))
		document.getElementById('nav-categorias')
			.insertBefore(this.filter_selected_btn, document.getElementById('nav-categorias').firstChild)
	}
});