<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['category', 'user'])->latest()->get();
        $data['articles'] = $articles;
        return view('article.index', $data);
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        $data = [
            'categories' => $categories,
            'tags' => $tags
        ];
        return view('article.create', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'tag_id' => 'required|exists:tags,id',
            'status' => 'required',
        ]);

        $file = $request->file('featured_image');

        $article = Article::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->input('content'),
            'featured_image' => Storage::disk('public_uploads')->put('images', $file),
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'status' => $request->status,
        ]);

        //attach adalah untuk menyimpan data ke tabel pivot, karena relasi antara article dan tag adalah many to many
        $article->tags()->attach($request->tag_id);

        return redirect()->route('admin.article.index')->with('success', 'Article created successfully');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        $data = [
            'article' => $article,
            'categories' => $categories,
            'tags' => $tags
        ];
        return view('article.edit', $data);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'tag_id' => 'required|exists:tags,id',
            'status' => 'required',
        ]);

        $article = Article::findOrFail($id);
        $article->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->input('content'),
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'status' => $request->status,
        ]);


        $file = $request->file('featured_image');
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = Storage::disk('public_uploads')->put('images', $file);
            if (Storage::disk('public_uploads')->exists($article->featured_image)) {
                Storage::disk('public_uploads')->delete($article->featured_image);
            }
            $article->featured_image = Storage::disk('public_uploads')->put('images', $request->file('featured_image', $file));
            $article->save();
        }


        $article->tags()->sync($request->tag_id);

        return redirect()->route('admin.article.index')->with('success', 'Article updated successfully');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        if (Storage::disk('public_uploads')->exists($article->featured_image)) {
            Storage::disk('public_uploads')->delete($article->featured_image);
        }
        $article->tags()->detach();
        $article->delete();
        return redirect()->route('admin.article.index')->with('success', 'Article deleted successfully');
    }
}
