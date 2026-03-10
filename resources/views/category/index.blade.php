@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="bg-green-500 text-white px-4 py-2 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@elseif(session('error'))
@foreach($errors->all() as $error)
    <div class="bg-red-500 text-white px-4 py-2 rounded-lg mb-4">
        {{ $error }}
    </div>
@endforeach
@endif


<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold">Category Management</h1>
    
    <div>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Category Name" class="border border-slate-300 rounded-lg px-4 py-2" required>
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg">Add Category</button>
        </form>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow">

    <table class="w-full    ">

        <thead>
            <tr class="border-b">
                <th class="text-left">No</th>
                <th class="text-left">Name</th>
                <th class="text-right">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($categories as $category)

            <tr class="border-b">

                <td>{{ $loop->iteration }}</td>

                <td>{{ $category->name }}</td>

                <td class="text-right flex gap-2 justify-end my-2">

                    <x-form-kategori :id="$category->id" :name="$category->name" />

                    <form action="{{ route('admin.categories.destroy',$category->id) }}" method="POST">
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