<?php

namespace App\Livewire\Description;

use Livewire\Component;
use App\Models\Product;
use App\Models\Description;
use App\Livewire\Forms\DescriptionForm;

class Edit extends Component
{
    public Description $description;

    public $title, $content, $product;

    public function rules()
    {
        return [
            'title' => 'required',
            'content' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Bitte einen Namen  eingeben',
            'content.required' => 'Bitte eine Beschreibung eingeben'
        ];
    }

    public function mount(Description $description)
    {
        $this->description = $description;

        $this->title = $description->title;
        $this->content = $description->content;

        $this->product = $description->product;
    }

    public function updateDescription()
    {
        $this->validate();

        $this->description->update(
            [
                'title' => $this->title,
                'content' => $this->content
            ]
        );

        return $this->redirect(route('products.show', $this->product->id));

    }

    public function render()
    {
        return view('livewire.description.edit')->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
