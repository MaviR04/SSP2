<?php

namespace App\Livewire;

use Laravel\Pail\ValueObjects\Origin\Console;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use App\Models\products;


class ProductImageUpload extends Component
{
    use WithFileUploads;

    public $productId;
    public $photo;

    protected $rules = [
        'photo' => 'image|max:2048'
    ];

    public function save(){
        $this ->validate();
        $path = $this->photo->store('products', 'public');
        $product = products::findOrFail($this->productId);
        $product->image_path = str_replace('public/', 'storage/', $path);
        
        $product->save();
        session()->flash('message', 'Product image uploaded successfully.');
    }
    public function render()
    {
        $product = products::find($this->productId);
        return view('livewire.product-image-upload',compact('product'));
    }
}
