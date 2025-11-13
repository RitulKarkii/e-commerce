<div>

<button type="button" wire:click="showCreateModal" class="btn btn-primary">Create category</button>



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
            <form wire:submit="createCategory">
                <div>
                    <label for="name">Name of category</label>
                    <input type="text" class="form-control" wire:model="name">
                    @error("name")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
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
      <form wire:submit="editCategory">
                <div>
                    <label for="name">Name of category</label>
                    <input type="text" class="form-control" wire:model="name">
                    @error("name")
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


<div class="row">
  <div class="col-sm-12">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($records as $record)
        <tr>
          <td>{{ $record->name }}</td>
          <td>
            <button 
            wire:click="showEditModal({{ $record->id }})"
            type="button">Edit</button>



            <button 
            wire:confirm="Are you sure to remove this category?"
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
  </script>
  @endscript
</div>
