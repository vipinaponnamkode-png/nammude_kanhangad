<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->paginate(15);

        $categories = [];
        if (Schema::hasColumn('news', 'category')) {
            $categories = News::query()->distinct()->pluck('category')->filter()->values()->toArray();
        }
       
        if (empty($categories)) {
            $categories = ['General', 'Politics', 'Sports', 'Education'];
        }

        return view('admin.news.index', compact('news', 'categories'));
    }

    public function create()
    {
        $categories = [];
        if (Schema::hasColumn('news', 'category')) {
            $categories = News::query()->distinct()->pluck('category')->filter()->values()->toArray();
        }

        if (empty($categories)) {
            $categories = ['General', 'Politics', 'Sports', 'Education'];
        }

        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
        ]);

        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_breaking'] = $request->has('is_breaking') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        // Keep legacy `description` column in sync with `content` for compatibility
        if (Schema::hasColumn('news', 'description')) {
            $data['description'] = $data['content'];
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Article created successfully');
    }

    public function edit(News $news)
    {
        $categories = [];
        if (Schema::hasColumn('news', 'category')) {
            $categories = News::query()->distinct()->pluck('category')->filter()->values()->toArray();
        }

        if (empty($categories)) {
            $categories = ['General', 'Politics', 'Sports', 'Education'];
        }

        return view('admin.news.create', compact('news', 'categories'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
        ]);

        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_breaking'] = $request->has('is_breaking') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        // Keep legacy `description` column in sync with `content` for compatibility
        if (Schema::hasColumn('news', 'description')) {
            $data['description'] = $data['content'];
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Article updated successfully');
    }

    public function destroy(News $news)
    {
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Article deleted');
    }
}

