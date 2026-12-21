import '../css/app.css';
import { registerAdminPopovers } from './admin-popovers.js';

document.addEventListener('alpine:init', () => {
    registerAdminPopovers(window.Alpine);
    window.Alpine.data('catalogFilters', (district, period, villages, sort, expanded) => ({
        district, period, villages, sort, expanded,
        pendingSort: null,

        changePeriod(value) {
            this.period = value;
            if (!value) {
                this.sort = 'latest';
            } else if (this.pendingSort) {
                this.applySort(this.pendingSort);
            }
        },

        applySort(value) {
            this.$refs.sortMenu.open = false;
            if (value !== 'latest' && !this.period) {
                this.pendingSort = value;
                this.expanded = true;
                this.$nextTick(() => this.$refs.monthlyPeriod.focus());
                return;
            }

            this.pendingSort = null;
            this.sort = value;
            this.$refs.sortTrigger.focus({ preventScroll: true });
            this.$nextTick(() => this.$refs.sort.form.requestSubmit());
        },
    }));

    window.Alpine.data('homePreview', wire => ({
        keyword: '',
        applied: {},
        announcement: '',
        empty: false,
        choiceEffects: [],

        destroy() {
            this.choiceEffects.forEach(effect => window.Alpine.release(effect));
        },

        get filters() {
            return wire;
        },

        setupChoice(choice) {
            const trigger = choice.querySelector('.home-choice-trigger');
            const input = choice.querySelector('[x-ref="searchInput"]');
            const list = choice.querySelector('[x-anchor\\.bottom-start]');
            const options = [...list.querySelectorAll('[tabindex="0"]')];
            const selection = trigger.querySelector('div > span');
            const state = window.Alpine.$data(input);
            let highlighted = -1;

            list.id = 'home-choice-' + choice.dataset.field;
            selection.id = list.id + '-selection';
            list.classList.add('home-choice-options');
            list.setAttribute('role', 'listbox');
            list.setAttribute('aria-label', choice.dataset.label);
            input.setAttribute('role', 'combobox');
            input.setAttribute('aria-label', choice.dataset.label);
            input.setAttribute('aria-controls', list.id);
            input.setAttribute('aria-describedby', selection.id);
            options.forEach((option, index) => {
                option.id = list.id + '-' + index;
                option.tabIndex = -1;
                option.setAttribute('role', 'option');
            });

            const highlight = (index, scroll = false) => {
                highlighted = index;
                options.forEach((option, position) => {
                    option.classList.toggle('is-highlighted', position === index);
                });
                const option = options[index];
                if (option) {
                    input.setAttribute('aria-activedescendant', option.id);
                    if (scroll) {
                        this.$nextTick(() => {
                            if (state.focused && highlighted === index) option.scrollIntoView({ block: 'nearest' });
                        });
                    }
                } else {
                    input.removeAttribute('aria-activedescendant');
                }
            };

            const selectionEffect = window.Alpine.effect(() => {
                input.setAttribute('aria-expanded', String(state.focused));
                options.forEach((option, index) => {
                    option.setAttribute('aria-selected', String(state.isActive(state.options[index].id)));
                });
                if (!state.focused) highlight(-1);
            });
            this.choiceEffects.push(selectionEffect);

            // Keep touch and mouse presses from closing the menu via focusout before click can toggle it.
            trigger.addEventListener('pointerdown', event => {
                if (event.button === 0) event.preventDefault();
            });

            // Handle the trigger before maryUI's label click opens it again.
            trigger.addEventListener('click', event => {
                event.preventDefault();
                event.stopImmediatePropagation();
                input.focus({ preventScroll: true });
                state.focused = !state.focused;
            }, true);

            choice.addEventListener('focusout', event => {
                if (!choice.contains(event.relatedTarget)) state.focused = false;
            });

            input.addEventListener('keydown', event => {
                const { key } = event;
                if (!['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(key) && !(key === 'Escape' && state.focused)) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();

                if (key === 'Escape') {
                    state.focused = false;
                } else if (key === 'ArrowDown' || key === 'ArrowUp') {
                    const end = options.length - 1;
                    const next = highlighted < 0 ? (key === 'ArrowDown' ? 0 : end)
                        : Math.min(end, Math.max(0, highlighted + (key === 'ArrowDown' ? 1 : -1)));
                    state.focused = true;
                    highlight(next, true);
                } else if (state.focused && highlighted >= 0) {
                    options[highlighted].click();
                } else {
                    state.focused = !state.focused;
                }
            });
            choice.addEventListener('change-selection', () => {
                input.focus({ preventScroll: true });
                this.applyFilters();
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
            this.announcement = count ? count + ' properti ditemukan.' : 'Properti tidak ditemukan.';
        },

        chooseCategory(category) {
            if (this.filters.category === category) {
                this.resetCategory();

                return;
            }

            this.filters.category = category;
            this.search();
        },

        resetCategory() {
            const selected = this.$refs.categories.querySelector('[aria-pressed="true"]');
            this.filters.category = 'semua';
            this.applyFilters();
            selected?.focus({ preventScroll: true });
        },

        clearKeyword() {
            this.keyword = '';
            this.applyFilters();
            this.$refs.keyword.focus();
        },

        reset() {
            this.keyword = '';
            this.filters.district = 'semua';
            this.filters.category = 'semua';
            this.filters.period = 'semua';
            this.applyFilters();
        },

    }));
});


document.addEventListener('livewire:navigated', () => {
    document.documentElement.dataset.theme = localStorage.getItem('mary-theme') === '"dark"' ? 'dark' : 'light';
});

document.addEventListener('property-editor-map', ({ target }) => {
    import('./property-map.js').catch(() => {
        const status = target.querySelector('[data-map-status]');
        if (!status) return;
        status.textContent = 'Peta tidak dapat dimuat. Koordinat tetap dapat diisi.';
        status.hidden = false;
    });
});
