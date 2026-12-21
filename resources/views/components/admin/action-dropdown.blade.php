<div x-data="adminPopup" x-id="['admin-actions']"
    @keydown.escape="if (open) { $event.stopPropagation(); $event.preventDefault(); close(true) }"
    @focusout="if (open && $event.relatedTarget && !$el.contains($event.relatedTarget)) close()">
    <button type="button" x-ref="trigger" :aria-expanded="open" :aria-controls="$id('admin-actions')"
        {{ $trigger->attributes }} @click="toggle()"
        @keydown.arrow-down.prevent="if (!open) show(); $refs.menu.querySelector('button, a').focus()">
        {{ $trigger }}
    </button>
    <ul popover="auto" wire:ignore.self x-ref="menu" :id="$id('admin-actions')" class="admin-popover admin-action-menu"
        @toggle="syncPopup()" @click="if ($event.target.closest('a, button')) close()">
        {{ $slot }}
    </ul>
</div>
