<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
class LoginComponent extends Component
{
    public $email;
    public $password;


    public function render()
    {
        return view('livewire.login-component');
    }

    public function login(){
      $data=  $this->validate([
            "email"=>"required",
            "password"=>"required"
        ]);
        if (Auth::attempt($data)) {
            return $this->redirect('/dashboard', navigate: true);
        }

        $this->dispatch('error', message:"Invalid email id or password");


    }
}
