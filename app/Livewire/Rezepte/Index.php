<?php

namespace App\Livewire\Rezepte;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.rezepte.index')->layoutData([
            'title' => 'Rezepte',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
