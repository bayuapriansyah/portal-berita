@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold">Edit Article</h1>
</div>

<div class="bg-white p-6 rounded-lg shadow">
    <form action="{{ route('admin.article.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $article->title }}">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea class="form-control" id="content" name="content">{{ $article->content }}</textarea>
        </div>
        <div class="mb-3">
            <label for="featured_image" class="form-label">Image</label>
            <input type="file" class="form-control" id="featured_image" name="featured_image">
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-control" id="category_id" name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="tag_id" class="form-label">Tag</label>
            <select class="form-control" id="tag_id" name="tag_id">
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" {{ $article->tag_id == $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" id="status" name="status">
                <option value="draft" {{ $article->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ $article->status == 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

@endsection
