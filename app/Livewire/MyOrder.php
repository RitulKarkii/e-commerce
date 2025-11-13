<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order as OrderModel;
use Illuminate\Support\Facades\Auth;
class MyOrder extends Component
{
    public function render()
    {
        $records = OrderModel::with([
            "user",
            "user.user_detail",
            "payment",
            "order_details",
            "order_details.product"
        ])
        ->where("user_id", Auth::user()->id)
        ->orderBy("id", "DESC")
        ->paginate(30);
        return view('livewire.my-order', ["records"=>$records]);
    }
}
