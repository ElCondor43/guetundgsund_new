<?php

namespace App\Livewire\Angebote;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.angebote.index')->layoutData([
            'title' => 'Angebote',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
