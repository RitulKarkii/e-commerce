<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
class ProductDetail extends Component
{
    public $product_id;
    public function mount($product_id){
        $this->product_id = $product_id;
    }
    public function render()
    {
        $record = Product::with(['rates', 'rates.user'])->  find($this->product_id);
        
        return view('livewire.product-detail', ["record"=>$record]);
    }
}
