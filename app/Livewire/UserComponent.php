<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
class UserComponent extends Component
{
    use WithPagination;
    public function render()
    {
        $users = User::paginate(2);
        return view('livewire.user-component',["users"=>$users]);
    }
}
