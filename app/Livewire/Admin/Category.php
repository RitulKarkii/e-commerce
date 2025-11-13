<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;

use App\Models\Category as CategoryModel;

use Livewire\WithPagination;
class Category extends Component
{
    use WithPagination;

    public $name;

    public $idToUpdate;

    #[Layout('components.layouts.adminLayout')] 
    public function render()
    {

        $records = CategoryModel::paginate(1);
        return view('livewire.admin.category', ["records"=>$records]);
    }

    public function showCreateModal(){
        $this->dispatch('show-create-modal'); 
    }


    public function createCategory(){
        $this->validate([
            "name"=>"required"
        ]);

        $obj = new CategoryModel;
        $obj->name = $this->name;
        $obj->save();
        $this->dispatch('hide-create-modal'); 
    }


    public function deleteItem($id){
        CategoryModel::destroy($id);
    }

    public function showEditModal($id){
        $record = CategoryModel::find($id);
        $this->name = $record->name;
        $this->idToUpdate = $id;
        $this->dispatch('show-edit-modal'); 
    }

    public function editCategory(){
        $this->validate([
            "name"=>"required"
        ]);
        $record = CategoryModel::find($this->idToUpdate);
        $record->name = $this->name;
        $record->save();
        $this->dispatch('hide-edit-modal'); 
    }
}
