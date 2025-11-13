<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
class CartDetail extends Component
{

    public function render()
    {
        $records = Cart::with(["product"])
        ->where("user_id", Auth::user()->id)
        ->get();
        
        return view('livewire.cart-detail',["records"=>$records]);
    }

    public function decrement($id){
        $cart = Cart::find($id);
        $oldQty = $cart->qty;
        
        if($oldQty > 1){
            $cart->qty = $oldQty - 1;
            $cart->save();
        }

    }


    public function increment($id, $product_id){
      
        // check product is available
        $cartedQty = Cart::where("product_id", $product_id)->sum("qty");
        $product = Product::find($product_id);
        $productHaveQty = $product->qty;


        if($cartedQty == $productHaveQty){
            $this->dispatch('error', message:"Out of stock");
            return;
        }
        
        $cart = Cart::find($id);
        $cart->qty = $cart->qty + 1;
        $cart->save();

    }

    public function removeItem($id){
        Cart::destroy($id);
    }
}
