<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
class Dashboard extends Component
{
    use WithFileUploads;    

    public $profile;

    public function render()
    {
        return view('livewire.dashboard');
    }

    public function uploadData(){
      $path =   $this->profile->store('profiles', 'public');
      $user = Auth::user();
      $user->profile = $path;
      $user->save();

      $this->reset("profile");
    }
}
