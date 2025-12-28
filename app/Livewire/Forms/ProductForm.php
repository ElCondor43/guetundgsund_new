<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductForm extends Form
{

    public $title, $shortDescription, $longDescription, $active, $category, $price, $quantity, $picture;

    public function rules()
    {
        return [
            'title' => [
                'required',
                'unique:products,title,'
            ],
            'shortDescription' => 'required',
            'longDescription' => 'required',
            'active' => 'required',
            'category' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'picture' => [
                'required',
                'max:1024',
                'image'
            ]
        ];
    }

    public function messages() 
    {
        return [
            'title.required' => 'Bitte einen Namen für das Produkt eingeben',
            'title.unique' => 'Dieser Name existiert bereits',
            'shortDescription.required' => 'Bitte eine kurze Beschreibung für das Produkt eingeben',
            'longDescription.required' => 'Bitte die Details für das Produkt eingeben',
            'active.required' => 'Bitte auswählen',
            'category.required' => 'Bitte auswählen',
            'price' => 'Bitte einen Preis für das Produkt eingeben',
            'quantity' => 'Bitte eine Menge für das Produkt eingeben',
            'picture.required' => 'Bitte ein Bild auswählen',
            'picture.max' => 'Das Bild ist zu gross (Max. 1 MByte)',
            'picture.image' => 'Das ist kein Bild',
        ];
    }

    public function store() 
    {
        $this->validate();

        $pictureName = time() . '-' . htmlentities($this->title) . '.' . $this->picture->extension();
        $this->picture->storeAs('img/', $pictureName, 'web-public');

        Product::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'short_description' => $this->shortDescription,
            'long_description' => $this->longDescription,
            'active' => $this->active,
            'category_id' => $this->category,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'picture_path' => $pictureName
        ]);
    }
}
