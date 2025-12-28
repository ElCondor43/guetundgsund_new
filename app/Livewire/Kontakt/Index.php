<?php

namespace App\Livewire\Kontakt;

use App\Mail\AnfrageKunde;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Index extends Component
{
    public $email, $name, $phone, $message;

    public $showForm = true;

    public function rules()
    {
        return [
            'email' => [
                'required',
                'email'
            ],
            'name' => 'required',
            'phone' => 'numeric|nullable',
            'message' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'Bitte eine Email Adresse eingeben',
            'email.email' => 'Diese Email Adresse ist ungültig',
            'name.required' => 'Bitte Ihren Namen eingeben',
            'phone.numeric' => 'Bitte nur Zahlen eingeben',
            'message.required' => 'Bitte eine Nachricht eingeben',
        ];
    }

    public function form()
    {
        $this->validate();

        Mail::to('sylian.christ@gmail.com')->send(new AnfrageKunde($this));

        $this->showForm = false;
    }
    public function render()
    {
        return view('livewire.kontakt.index')->layoutData([
            'title' => 'Kontakt',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
