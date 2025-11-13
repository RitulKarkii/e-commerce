<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class HomeComponent extends Component
{
    use WithPagination;
    public $search;

    public function render()
    {
        $records = Product::where("name","like", "%".$this->search."%")->paginate(40);
        return view('livewire.home-component',["records"=>$records]);
    }

    public function addCart($id){
         if(! Auth::check()){
            return redirect(url("login"));
         }

         // check product is available
         $cartedQty = Cart::where("product_id", $id)->sum("qty");
         $product = Product::find($id);
         $productHaveQty = $product->qty;

         if($cartedQty == $productHaveQty){
            $this->dispatch('error', message:"Out of stock");
            return;
         }


         // check given product is carted or not
         $cart = Cart::where("user_id", Auth::user()->id)
         ->where("product_id", $id)->first();

         if($cart){
            // then only update the qty
            $cart->qty = $cart->qty + 1;
            $cart->save();
         }
         else{
            $cart = new Cart;
            $cart->user_id = Auth::user()->id;
            $cart->product_id = $id;
            $cart->save();
            $this->dispatch('carted');
         }  
         
         $this->dispatch('success', message:"Product added to cart");
    }
}
