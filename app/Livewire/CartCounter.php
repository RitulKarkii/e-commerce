<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

use Livewire\Attributes\On; 
class CartCounter extends Component
{
    public $cart=0;

    #[On('carted')] 
    public function render()
    {

        if(Auth::check()){
            $this->cart = Cart::where("user_id", Auth::user()->id)->count();
        }
        

        return view('livewire.cart-counter');
    }
}
