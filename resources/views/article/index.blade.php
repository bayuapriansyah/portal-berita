@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="bg-green-500 text-white px-4 py-2 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-semibold">Article Management</h1>
        <a href="{{ route('admin.article.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg">Add Article</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left">No</th>
                    <th class="text-left">Image</th>
                    <th class="text-left">Title</th>
                    <th class="text-left">Category</th>
                    <th class="text-left">Content</th>
                    <th class="text-left">Author</th>
                    <th class="text-left">Status</th>
                    <th class="text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr class="border-b">
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ asset('uploads/' . $article->featured_image) }}" alt="{{ $article->title }}"
                                class="w-20 h-20 object-cover"></td>
                        <td>{{ Str::limit($article->title, 10) }}</td>
                        <td>{{ $article->category->name }}</td>
                        <td>{{ Str::limit($article->content, 15) }}</td>
                        <td>{{ $article->user->name}}</td>
                        <td>{{ $article->status }}</td>
                        <td class="flex gap-2 mt-2">
                            <a href="{{ route('admin.article.edit', $article->id) }}"
                                class="bg-yellow-500 text-white px-4 py-2 rounded-lg"><i
                                    class="material-symbols-outlined">edit</i></a>
                            <form action="{{ route('admin.article.destroy', $article->id) }}" method="POST">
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
@endsection