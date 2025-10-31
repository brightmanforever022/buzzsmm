<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CustomDropdown extends Component
{
    /**
     * Create a new component instance.
     */
    public $name;
    public $label;
    public $id;
    public $options;
    public $selected;
    public $placeholder;
    public $modalId;

    public function __construct($name, $label = '', $options = [], $selected = null, $placeholder = 'Select...', $id, $modalId)
    {
        $this->name = $name;
        $this->label = $label;
        $this->options = $options;
        $this->selected = $selected;
        $this->placeholder = $placeholder;
        $this->id = $id;
        $this->modalId = $modalId;
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.custom-dropdown');
    }
}
