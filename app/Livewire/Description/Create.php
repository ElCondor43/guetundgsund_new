<?php

namespace App\Livewire\Description;

use App\Models\Description;
use App\Models\Product;
use Livewire\Component;
use App\Livewire\Forms\DescriptionForm;

class Create extends Component
{
    public Product $product;

    public $title, $content;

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
    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function saveDescription()
    {
        $this->validate();

        if(count($this->product->descriptions) === 0){
            $order = 1;
        } else {
            $order = $this->product->descriptions->max()->order;
            $order++;
        }

        Description::create([
            'product_id' => $this->product->id,
            'order' => $order,
            'title' => $this->title,
            'content' => $this->content
        ]);

        return redirect(route('products.show', $this->product->id));
    }

    public function render()
    {
        return view('livewire.description.create')->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }

}
