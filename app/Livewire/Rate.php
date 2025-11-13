<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Rate as RateModel;
use Illuminate\Support\Facades\Auth;
class Rate extends Component
{
    public $product_id;
    public $product;

    public $rate;
    public $comment;

    

    public function mount($product_id){

        $record = RateModel::where("product_id", $product_id)
        ->where("user_id", Auth::user()->id)->first();

        if($record){
            $this->rate = $record->rate;
            $this->comment = $record->comment;
        }

        $this->product = Product::find($product_id);

        $this->product_id = $product_id;
    }
    public function render()
    {
        return view('livewire.rate');
    }

    public function rateItem(){
        $this->validate([
            "rate"=>"required",
            "comment"=>"nullable|max:250"
        ]);

        // check item already rated or not
        $rated = RateModel::where("user_id", Auth::user()->id)
        ->where("product_id", $this->product_id)->first();

        if($rated){
            // only update
            $rated->rate = $this->rate;
            $rated->comment= $this->comment;
            $rated->save();
        }
        else{
            // insert new
            $rate = new RateModel;
            $rate->user_id = Auth::user()->id;
            $rate->product_id = $this->product_id;
            $rate->rate = $this->rate;
            $rate->comment = $this->comment;
            $rate->save();
        }
        return redirect(url("my-orders"));
    }
}
