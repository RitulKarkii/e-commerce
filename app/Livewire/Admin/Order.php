<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order as OrderModel;
class Order extends Component
{
    #[Layout('components.layouts.adminLayout')] 
    public function render()
    {
        $records = OrderModel::with([
            "user",
            "user.user_detail",
            "payment",
            "order_details",
            "order_details.product"
        ])
        ->orderBy("id", "DESC")
        ->paginate(30);
        return view('livewire.admin.order', ["records"=>$records]);
    }
}
