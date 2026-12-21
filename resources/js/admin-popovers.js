function popup() {
    return {
        open: false,
        listeners: null,

        toggle() {
            if (this.open) this.close();
            else this.show();
        },

        show() {
            this.position();
            this.$refs.menu.showPopover();
            this.open = true;
        },

        close(focus = false) {
            this.$refs.menu.hidePopover();
            this.open = false;
            if (focus) this.$refs.trigger.focus({ preventScroll: true });
        },

        syncPopup() {
            this.open = this.$refs.menu.matches(':popover-open');
            this.listeners?.abort();
            if (!this.open) return;

            this.listeners = new AbortController();
            const options = { signal: this.listeners.signal, passive: true };
            const position = event => {
                if (!(event.target instanceof Node && this.$refs.menu.contains(event.target))) this.position();
            };
            window.addEventListener('scroll', position, { ...options, capture: true });
            window.addEventListener('resize', position, options);
            window.visualViewport?.addEventListener('resize', position, options);
            window.visualViewport?.addEventListener('scroll', position, options);
            this.position();
        },

        position() {
            const menu = this.$refs.menu;
            const rect = this.$refs.trigger.getBoundingClientRect();
            const viewport = window.visualViewport;
            const top = (viewport?.offsetTop ?? 0) + 8;
            const bottom = top + (viewport?.height ?? window.innerHeight) - 16;
            const left = (viewport?.offsetLeft ?? 0) + 8;
            const width = (viewport?.width ?? document.documentElement.clientWidth) - 16;
            const below = bottom - rect.bottom - 6;
            const above = rect.top - top - 6;
            const action = menu.classList.contains('admin-action-menu');
            const menuWidth = Math.min(action ? Math.max(rect.width, 176) : rect.width, width);
            menu.style.width = `${menuWidth}px`;
            menu.style.maxHeight = '288px';
            const desired = menu.scrollHeight || 288;
            const minimumBelow = menu.hasAttribute('data-prefer-below') ? Math.min(desired, 144) : desired;
            const flip = below < minimumBelow && above > below;

            Object.assign(menu.style, {
                left: `${Math.max(left, Math.min(action ? rect.right - menuWidth : rect.left, left + width - menuWidth))}px`,
                top: flip ? 'auto' : `${Math.max(top, rect.bottom + 6)}px`,
                bottom: flip ? `${Math.max(0, window.innerHeight - rect.top + 6)}px` : 'auto',
                maxHeight: `${Math.max(0, Math.min(288, flip ? above : below))}px`,
            });
        },

        destroy() {
            this.listeners?.abort();
        },
    };
}

export function registerAdminPopovers(Alpine) {
    Alpine.data('adminPopup', popup);
    Alpine.data('adminSelect', (wire, model) => ({
        ...popup(),
        enhanced: typeof HTMLElement.prototype.showPopover === 'function',
        options: [],
        query: '',
        active: -1,
        observer: null,

        init() {
            if (!this.enhanced) return;
            this.readOptions();
            this.observer = new MutationObserver(() => this.readOptions());
            this.observer.observe(this.$refs.select, { childList: true, subtree: true, attributes: true });
        },

        destroy() {
            this.listeners?.abort();
            this.observer?.disconnect();
        },

        readOptions() {
            this.options = Array.from(this.$refs.select.options, ({ value, label, disabled }) => ({ value, label, disabled }));
            if (this.open) this.$nextTick(() => this.position());
        },

        get value() {
            return String(wire.$get(model) ?? '');
        },

        get matches() {
            const query = this.query.trim().toLocaleLowerCase('id');
            return this.options.filter(({ label }) => label.toLocaleLowerCase('id').includes(query));
        },

        get selection() {
            return this.options.find(option => option.value === this.value)?.label ?? '';
        },

        search(query) {
            this.query = query;
            this.active = this.matches.findIndex(option => !option.disabled);
            this.$nextTick(() => {
                this.position();
                this.revealOption();
            });
        },

        show() {
            this.query = '';
            this.active = this.matches.findIndex(option => option.value === this.value && !option.disabled);
            this.position();
            this.$refs.menu.showPopover();
            this.open = true;
            this.$nextTick(() => {
                (this.$refs.search ?? this.$refs.list).focus({ preventScroll: true });
                this.revealOption();
            });
        },

        choose(option) {
            if (!option || option.disabled) return;
            const select = this.$refs.select;
            if (select.value !== option.value) {
                select.value = option.value;
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }
            this.close(true);
        },

        revealOption() {
            this.$refs.list.children[this.active]?.scrollIntoView({ block: 'nearest' });
        },

        keys(event) {
            const { key } = event;
            if (key === 'Escape' && this.open) {
                event.preventDefault();
                event.stopPropagation();
                this.close(true);
            } else if (this.open && (key === 'Enter' || (key === ' ' && event.target === this.$refs.list))
                && event.target !== this.$refs.trigger) {
                event.preventDefault();
                this.choose(this.matches[this.active]);
            } else if (['ArrowDown', 'ArrowUp'].includes(key)) {
                event.preventDefault();
                if (!this.open) {
                    this.show();
                    return;
                }
                const step = key === 'ArrowDown' ? 1 : -1;
                let index = this.active < 0 ? (step === 1 ? 0 : this.matches.length - 1) : this.active + step;
                while (this.matches[index]?.disabled) index += step;
                if (!this.matches[index]) return;
                this.active = index;
                this.revealOption();
            }
        },
    }));
}
