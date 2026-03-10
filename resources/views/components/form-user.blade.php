<!-- Button trigger modal -->
@if($userId)
    <button type="button" class="btn btn-warning px-4 py-2" data-bs-toggle="modal" data-bs-target="#formUser{{ $userId }}">
        <i class="material-symbols-outlined">edit</i>
    </button>
@else
    <button type="button" class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#formUser">
        <i class="material-symbols-outlined">add</i>
    </button>
@endif

<!-- Modal -->
<div class="modal fade" id="formUser{{ $userId ?? '' }}" tabindex="-1" aria-labelledby="formUserLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="formUserLabel">{{ $userId ? 'Edit User' : 'Create User' }}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form method="POST"
                    action="{{ $userId ? route('admin.user.update', $userId) : route('admin.user.store') }}">
                    @csrf
                    @if($userId)
                        @method('PUT')
                    @endif
                    <div class="mb-3 text-left">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $name }}">
                    </div>
                    <div class="mb-3 text-left">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $email }}">
                    </div>
                    <div class="mb-3 text-left">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="{{ $userId ? 'Leave blank to keep current password' : 'Enter password' }}">
                    </div>
                    <div class="mb-3 text-left">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="" disabled {{ !$role ? 'selected' : '' }}>Select Role</option>
                            @foreach ($allRoles as $item)
                                <option value="{{ $item->id }}" {{ ($role && $role->id == $item->id) ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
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