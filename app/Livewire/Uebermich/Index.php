<?php

namespace App\Livewire\Uebermich;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.uebermich.index')->layoutData([
            'title' => 'Etwas Über mich',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
