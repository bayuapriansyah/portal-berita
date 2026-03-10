<!-- Button trigger modal -->
<button type="button" class="btn btn-warning px-4 py-2" data-bs-toggle="modal" data-bs-target="#formCategory{{ $id }}">
  <i class="material-symbols-outlined">edit</i>
</button>

<!-- Modal -->
<div class="modal fade" id="formCategory{{ $id }}" tabindex="-1" aria-labelledby="formCategoryLabel{{ $id }}" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="formCategoryLabel">Edit Category</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('admin.categories.update', $id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3 text-left">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $name }}">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
    </div>
  </div>
</div>