<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Product as ProductModel;
use App\Models\Category;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
class Product extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $name;
    public $price;
    public $sale_price;
    public $qty;
    public $details;
    public $image;
    public $category_id;

    public $idToUpdate;

    public $categories=[];

    public $oldImage;


    public function mount(){
        $this->categories = Category::get();
    }


    #[Layout('components.layouts.adminLayout')] 
    public function render()
    {
        $records = ProductModel::paginate(1);
        return view('livewire.admin.product', ["records"=>$records]);
    }

    public function showCreateModal(){
     $this->dispatch('show-create-modal'); 
    }


    public function createProduct(){
        $this->validate([
            "name"=>"required",
            "price"=>"required",
            "sale_price"=>"required",
            "qty"=>"required",
            "details"=>"required",
            "image"=>"required",
            "category_id"=>"required"
        ]);

        $obj = new ProductModel;
        $obj->name = $this->name;
        $obj->price = $this->price;
        $obj->sale_price = $this->sale_price;
        $obj->qty = $this->qty;
        $obj->details = $this->details;
        $obj->category_id = $this->category_id;


        $path = $this->image->storePublicly('products', 'public');
        $obj->image = $path;
        $obj->save();
        $this->dispatch('hide-create-modal'); 
    }


    public function deleteItem($id){
        ProductModel::destroy($id);
    }

    public function showEditModal($id){
        $record = ProductModel::find($id);
        $this->name = $record->name;
        $this->price = $record->price;
        $this->sale_price = $record->sale_price;
        $this->qty = $record->qty;
        $this->details = $record->details;
        $this->category_id = $record->category_id;      
        $this->idToUpdate = $id;
        $this->dispatch('show-edit-modal'); 
    }

    public function editProduct(){
        $this->validate([
            "name"=>"required",
            "price"=>"required",
            "sale_price"=>"required",
            "qty"=>"required",
            "details"=>"required",            
            "category_id"=>"required"           
        ]);
        $obj = ProductModel::find($this->idToUpdate);        
        $obj->name = $this->name;
        $obj->price = $this->price;
        $obj->sale_price = $this->sale_price;
        $obj->qty = $this->qty;
        $obj->details = $this->details;
        $obj->category_id = $this->category_id;
        $obj->save();
        $this->dispatch('hide-edit-modal'); 
    }


    public function showEditImageModal($id){
        $record = ProductModel::find($id);
        $this->oldImage = $record->image;
        $this->idToUpdate = $id;
        $this->dispatch('show-edit-image-modal'); 
    }


    public function editImage(){
        $this->validate([
            "image"=>"required"          
        ]);
        $obj = ProductModel::find($this->idToUpdate);        
        $path = $this->image->storePublicly('products', 'public');
        $obj->image = $path;
        $obj->save();
        $this->dispatch('hide-edit-image-modal'); 
    }
}
