//
document.addEventListener('alpine:init', () => {
    window.Alpine.data('homePreview', wire => ({
        keyword: '',
        applied: {},
        announcement: '',
        empty: false,
        preview: {},

        get filters() {
            return wire;
        },

        setupChoice(choice) {
            const input = choice.querySelector('[x-ref="searchInput"]');
            const list = choice.querySelector('[x-anchor\\.bottom-start]');
            const menu = list.parentElement;
            const options = list.querySelectorAll('[tabindex="0"]');
            const selection = choice.querySelector('.home-choice-trigger > div > span');

            list.id = 'home-choice-' + choice.dataset.field;
            selection.id = list.id + '-selection';
            list.classList.add('home-choice-options');
            list.setAttribute('role', 'listbox');
            list.setAttribute('aria-label', choice.dataset.label);
            input.setAttribute('role', 'combobox');
            input.setAttribute('aria-label', choice.dataset.label);
            input.setAttribute('aria-controls', list.id);
            input.setAttribute('aria-describedby', selection.id);
            options.forEach(option => option.setAttribute('role', 'option'));

            const update = () => {
                input.setAttribute('aria-expanded', String(menu.style.display !== 'none'));
                options.forEach(option => {
                    option.setAttribute('aria-selected', String(option.classList.contains('border-s-base-content')));
                });
            };
            new MutationObserver(update).observe(menu, { subtree: true, attributeFilter: ['class', 'style'] });
            update();

            choice.addEventListener('keydown', event => {
                if (event.target === input && ['Enter', ' '].includes(event.key)) {
                    event.preventDefault();
                    input.click();
                } else if (event.target.matches('[role="option"]') && ['ArrowUp', 'ArrowDown', 'Enter', ' '].includes(event.key)) {
                    event.preventDefault();

                    if (event.key === ' ') {
                        event.target.click();
                    }
                } else if (event.key === 'Escape' && menu.style.display !== 'none') {
                    input.focus();
                }
            });
            choice.addEventListener('change-selection', () => {
                requestAnimationFrame(() => input.focus({ preventScroll: true }));
            });
        },

        matches(card) {
            const { keyword, district, category, period } = this.applied;
            const text = [card.name, card.district, card.category, 'Balangan'].join(' ').toLocaleLowerCase('id');

            return (!keyword || text.includes(keyword))
                && (!district || district === 'semua' || card.district === district)
                && (!category || category === 'semua' || card.category === category)
                && (!period || period === 'semua' || card.period === period);
        },

        search() {
            this.applyFilters();
            this.$refs.catalogHeading.focus();
        },

        applyFilters() {
            this.applied = {
                keyword: this.keyword.trim().toLocaleLowerCase('id'),
                district: this.filters.district,
                category: this.filters.category,
                period: this.filters.period,
            };

            const count = Array.from(this.$refs.cards.children).filter(card => this.matches(card.dataset)).length;
            this.empty = count === 0;
            this.announcement = count ? count + ' contoh properti ditemukan.' : 'Contoh properti tidak ditemukan.';
        },

        chooseCategory(category) {
            if (this.filters.category === category) {
                this.reset();

                return;
            }

            this.filters.category = category;
            this.search();
        },

        reset() {
            this.keyword = '';
            this.filters.district = 'semua';
            this.filters.category = 'semua';
            this.filters.period = 'semua';
            this.applyFilters();
        },

        openPreview(card) {
            this.preview = { ...card };
            this.$refs.previewDialog.showModal();
        },
    }));
});
