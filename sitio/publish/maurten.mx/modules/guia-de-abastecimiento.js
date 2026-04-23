new Vue(
{
    el: '#filtroApp',
    data:
    {
        selectedFilter: 'Todos',
        filters: ['Todos', 'Ciclismo', 'Correr', 'Triatlón'],
        cards: window.cardData,
        tarjetaId: null,
        modalCard: {}
    },
    computed:
    {
        filteredCards()
        {
            if(this.selectedFilter === 'Todos')
            {
                return this.cards;
            }
            return this.cards.filter(card => card.category === this.selectedFilter);
        },
    },

    methods:
    {
        selectFilter(filter)
        {
            this.selectedFilter = filter;
            this.tarjetaId = null;
        },

        expandir(id)
        {
            this.tarjetaId = this.tarjetaId === id ? null : id;
        },

        abrirModal(card)
        {
            this.modalCard = card;
            $('#detalleModal').modal('show');
        }
    },
});
