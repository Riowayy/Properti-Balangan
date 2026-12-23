<?php

namespace App\Livewire\Admin;

use App\Actions\CreatePropertyOwner;
use App\Livewire\PropertyEditor as SharedPropertyEditor;

class PropertyEditor extends SharedPropertyEditor
{
    public bool $ownerOpen = false;

    public array $newOwner = ['name' => '', 'whatsapp_number' => ''];

    public function addOwner(CreatePropertyOwner $create): void
    {
        $this->resetValidation(['name', 'whatsapp_number']);
        $owner = $create($this->newOwner);
        $this->form['owner'] = (string) $owner->id;
        $this->selectOwner($owner->id);
        $this->reset('newOwner', 'ownerOpen');
    }
}
