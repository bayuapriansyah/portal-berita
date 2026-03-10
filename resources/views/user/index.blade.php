@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="bg-green-500 text-white px-4 py-2 rounded-lg mb-4">
    {{ session('success') }}
</div>
@endif
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-semibold">User Management</h1>

            <x-form-user :all-roles="$roles" />
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left">No</th>
                        <th class="text-left">Name</th>
                        <th class="text-left">Email</th>
                        <th class="text-left">Role</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b ">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->roles->first()->name ?? 'No Role' }}</td>
                            <td class="flex gap-2 my-2 justify-end">
                                <x-form-user :userId="$user->id" :name="$user->name" :email="$user->email"
                                    :role="$user->roles->first()" :all-roles="$roles" />
                                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-4 py-2 rounded-lg"><i
                                            class="material-symbols-outlined">delete</i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection