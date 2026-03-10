@extends('layouts.app')

    @section('content')

    @if(session('success'))
    <div class="bg-green-500 text-white px-4 py-2 rounded-lg mb-4">
        {{ session('success') }}
    </div>
    @endif
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-semibold">Tag Management</h1>
        
        <form action="{{ route('admin.tag.store') }}" method="POST">
            @csrf
            <input type="text" name="name" id="name" placeholder="Create Tag" class="border border-slate-400 rounded-lg px-4 py-2" required>
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg">Create</button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left">No</th>
                    <th class="text-left">Name</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tags as $tag)
                    <tr class="border-b ">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $tag->name }}</td>
                        <td class="flex gap-2 my-2 justify-end">
                            <x-form-tag :tagId="$tag->id" :name="$tag->name" />
                            <form action="{{ route('admin.tag.destroy', $tag->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-4 py-2 rounded-lg"><i class="material-symbols-outlined">delete</i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection