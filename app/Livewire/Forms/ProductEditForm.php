<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Product;

class ProductEditForm extends Form
{
    public ?Product $product;

    public $title, $shortDescription, $longDescription, $active, $category, $price, $quantity, $picture, $id, $newPicture;

    public function rules()
    {
        return [
            'title' => [
                'required',
                'unique:products,title,' . $this->id
            ],
            'shortDescription' => 'required',
            'longDescription' => 'required',
            'active' => 'required',
            'category' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'newPicture' => [
                'nullable',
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
            'newPicture.max' => 'Das Bild ist zu gross (Max. 1 MByte)',
            'newPicture.image' => 'Das ist kein Bild',
        ];
    }

    public function setProduct(Product $product)
    {
        $this->product = $product;

        $this->title = $product->title;
        $this->shortDescription = $product->short_description;
        $this->longDescription = $product->long_description;
        $this->active = $product->active;
        $this->category = $product->category_id;
        $this->price = $product->price;
        $this->quantity = $product->quantity;
        $this->picture = $product->picture_path;
        $this->id = $product->id;

    }

    public function update()
    {
        $this->validate();

        $pictureName = '';

        if (empty($this->newPicture)) {

            $pictureName = $this->picture;

        } else {

            // Delete Old Image
            if (file_exists(public_path('img/') . $this->picture)) {
                unlink(public_path('img/') . $this->picture);
            }

            // Save New Image
            $pictureName = time() . '-' . htmlentities($this->title) . '.' . $this->newPicture->extension();
            $this->newPicture->storeAs('img/', $pictureName, 'web-public');
        }

        $this->product->update([
            'title' => $this->title,
            'short_description' => $this->shortDescription,
            'long_description' => $this->longDescription,
            'active' => $this->active,
            'category_id' => $this->category,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'picture_path' => $pictureName
        ]
        );
    }
}
