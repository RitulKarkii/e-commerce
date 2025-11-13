
<div>

<button type="button" wire:click="showCreateModal" class="btn btn-primary">Create Product</button>



<!-- create modal -->
<div 
wire:ignore.self
class="modal fade" id="createModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <form wire:submit="createProduct" enctype="multipart/form-data">
              <div>
                    <label for="categories">Select category</label>
                    <select class="form-control" wire:model="category_id">
                      <option value=""></option>
                      @foreach($categories as $category)
                      <option value="{{ $category->id }}">{{  $category->name }}</option>
                      @endforeach
                    </select>
                    @error("category_id")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="name">Name of product</label>
                    <input type="text" class="form-control" wire:model="name">
                    @error("name")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="price">Price of product</label>
                    <input type="number" class="form-control" wire:model="price">
                    @error("price")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="sale_price">sale price of product</label>
                    <input type="number" class="form-control" wire:model="sale_price">
                    @error("sale_price")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="qty">Qty of product</label>
                    <input type="number" class="form-control" wire:model="qty">
                    @error("qty")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="details">Details of product</label>
                    <textarea class="form-control" wire:model="details"></textarea>
                    @error("details")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="image">Image of product</label>
                    <input type="file" class="form-control" wire:model="image">
                    @error("image")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div wire:loading wire:target="image">Uploading...</div>

                @if ($image) 
                    <img src="{{ $image->temporaryUrl() }}" class="w-25">
                @endif
                <div>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>


<!-- edit modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form wire:submit="editProduct">
              <div>
                    <label for="categories">Select category</label>
                    <select class="form-control" wire:model="category_id">
                      <option value=""></option>
                      @foreach($categories as $category)
                      <option value="{{ $category->id }}">{{  $category->name }}</option>
                      @endforeach
                    </select>
                    @error("category_id")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="name">Name of product</label>
                    <input type="text" class="form-control" wire:model="name">
                    @error("name")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="price">Price of product</label>
                    <input type="number" class="form-control" wire:model="price">
                    @error("price")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="sale_price">sale price of product</label>
                    <input type="number" class="form-control" wire:model="sale_price">
                    @error("sale_price")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="qty">Qty of product</label>
                    <input type="number" class="form-control" wire:model="qty">
                    @error("qty")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="details">Details of product</label>
                    <textarea class="form-control" wire:model="details"></textarea>
                    @error("details")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


               
                <div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>


<!-- edit image -->

<!-- edit modal -->
<div 
wire:ignore.self
class="modal fade" id="editImageModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form wire:submit="editImage">

            @if($oldImage)
            <img src="{{ asset('storage/'. $oldImage) }}" alt="" class="w-25">
            @endif
        
              <div>
                    <label for="image">Image of product</label>
                    <input type="file" class="form-control" wire:model="image">
                    @error("image")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div wire:loading wire:target="image">Uploading.c..</div>
                

                @if ($image) 
                    <img src="{{ $image->temporaryUrl() }}" class="w-25">
                @endif


                <div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-sm-12">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($records as $record)
        <tr>
          <td>
            <img src="{{ asset('storage/'.$record->image  ) }}" style="width:40px;" alt="">
          </td>
          <td>{{ $record->name }}</td>
          <td>
          <button 
            wire:click="showEditImageModal({{ $record->id }})"
            type="button">Edit Image</button>


            <button 
            wire:click="showEditModal({{ $record->id }})"
            type="button">Edit</button>



            <button 
            wire:confirm="Are you sure to remove this item?"
            wire:click="deleteItem({{ $record->id }})"
            type="button" 
            class="btn btn-danger btn-sm">Delete</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div>
      {{ $records->links() }}
    </div>

    </div>
  </div>




  @script
  <script>

  const createModal = new bootstrap.Modal('#createModal', {
    keyboard: false
  });

  const editModal = new bootstrap.Modal('#editModal', {
    keyboard: false
  });

  const editImageModal = new bootstrap.Modal('#editImageModal', {
    keyboard: false
  });


      $wire.on('show-create-modal', (event) => {
          createModal.show();
      });

      $wire.on('hide-create-modal', (event) => {
          createModal.hide();
      });


      $wire.on('show-edit-modal', (event) => {
          editModal.show();
      });

      $wire.on('hide-edit-modal', (event) => {
          editModal.hide();
      });


      $wire.on('show-edit-image-modal', (event) => {
          editImageModal.show();
      });

      $wire.on('hide-edit-image-modal', (event) => {
          editImageModal.hide();
      });
  </script>
  @endscript
</div>
