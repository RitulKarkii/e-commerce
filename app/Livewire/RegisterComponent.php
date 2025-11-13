<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
class RegisterComponent extends Component
{

    public $name;
    public $email;
    public $password;

    public function render()
    {
        return view('livewire.register-component');
    }

    public function register(){

        $this->validate([
            "name"=>"required",
            "email"=>"required",
            "password"=>"required"
        ]);

        $user = new User();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->password = $this->password;
        $user->save();


        // now empty the fields

        $this->reset("name","email","password");


        // dispatch events
        $this->dispatch('success', message:"New account created successfully");
    }
}
