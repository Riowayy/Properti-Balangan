<?php

namespace App\View\Components;

trait CleansChoicesNavigation
{
    public function render(): string
    {
        // maryUI 2.9 keeps this document listener after each component is removed.
        return preg_replace(
            '/(elements\.forEach\(el =>\s+el\.remove\(\)\);\s*)\}\);/',
            '$1}, { once: true });',
            parent::render(),
        );
    }
}
