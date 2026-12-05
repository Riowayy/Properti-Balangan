//
document.addEventListener('alpine:init', () => {
    window.Alpine.data('homePreview', () => ({
        keyword: '',
        district: '',
        category: '',
        period: '',
        applied: {},
        announcement: '',
        empty: false,
        preview: {},

        matches(card) {
            const { keyword, district, category, period } = this.applied;
            const text = [card.name, card.district, card.category, 'Balangan'].join(' ').toLocaleLowerCase('id');

            return (!keyword || text.includes(keyword))
                && (!district || card.district === district)
                && (!category || card.category === category)
                && (!period || card.period === period);
        },

        search() {
            this.applyFilters();
            this.$refs.catalogHeading.focus();
        },

        applyFilters() {
            this.applied = {
                keyword: this.keyword.trim().toLocaleLowerCase('id'),
                district: this.district,
                category: this.category,
                period: this.period,
            };

            const count = Array.from(this.$refs.cards.children).filter(card => this.matches(card.dataset)).length;
            this.empty = count === 0;
            this.announcement = count ? count + ' contoh properti ditemukan.' : 'Contoh properti tidak ditemukan.';
        },

        chooseCategory(category) {
            this.keyword = '';
            this.district = '';
            this.category = category;
            this.period = '';
            this.search();
        },

        reset() {
            this.keyword = '';
            this.district = '';
            this.category = '';
            this.period = '';
            this.applyFilters();
        },

        openPreview(card) {
            this.preview = { ...card };
            this.$refs.previewDialog.showModal();
        },
    }));
});
