<?php

namespace App\Livewire\Cms;

use App\Models\CustomField;
use Livewire\Component;

class RepeaterContainer extends Component
{
    public int $fieldId;
    public string $namePrefix = 'meta';
    public array $items = [];

    protected $listeners = ['refresh' => '$refresh'];

    public function mount($fieldId, $namePrefix = 'meta', $value = null)
    {
        $this->fieldId = $fieldId;
        $this->namePrefix = $namePrefix;

        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        $this->items = is_array($value) ? array_values($value) : [];
    }

    public function addItem()
    {
        $this->items[] = [];
    }

    public function removeItem($index)
    {
        if (isset($this->items[$index])) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function render()
    {
        $field = CustomField::with('children')->findOrFail($this->fieldId);
        return view('livewire.cms.repeater-container', [
            'field' => $field,
            'namePrefix' => $this->namePrefix,
        ]);
    }
}