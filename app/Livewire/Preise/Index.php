<?php

namespace App\Livewire\Preise;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.preise.index')->layoutData([
            'title' => 'Preise und Termine',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
