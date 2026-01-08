<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSectionController extends Controller
{
    public function index()
    {
        $sections = AboutSection::orderBy('order')->get();
        return view('admin.about.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'slug' => 'required|string|unique:about_sections,slug',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'is_visible' => 'boolean',
        ]);

        // ensure order is an integer and never null (DB column is NOT NULL)
        $data['order'] = isset($data['order']) && $data['order'] !== '' ? (int) $data['order'] : 0;

        // checkbox may be absent when unchecked; coerce to 1/0
        $data['is_visible'] = $request->has('is_visible') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('about', 'public');
        }

        AboutSection::create($data);

        return redirect()->route('admin.about.index')->with('success', 'Section created.');
    }

    public function show(AboutSection $aboutSection)
    {
        return view('admin.about.show', compact('aboutSection'));
    }

    public function edit(AboutSection $aboutSection)
    {
        return view('admin.about.edit', compact('aboutSection'));
    }

    public function update(Request $request, AboutSection $aboutSection)
    {
        $data = $request->validate([
            'slug' => 'required|string|unique:about_sections,slug,' . $aboutSection->id,
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'is_visible' => 'boolean',
        ]);

        // ensure order is an integer and never null
        $data['order'] = isset($data['order']) && $data['order'] !== '' ? (int) $data['order'] : ($aboutSection->order ?? 0);

        // checkbox may be absent when unchecked; coerce to 1/0
        $data['is_visible'] = $request->has('is_visible') ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($aboutSection->image) {
                Storage::disk('public')->delete($aboutSection->image);
            }
            $data['image'] = $request->file('image')->store('about', 'public');
        }

        $aboutSection->update($data);

        return redirect()->route('admin.about.index')->with('success', 'Section updated.');
    }

    public function destroy(AboutSection $aboutSection)
    {
        if ($aboutSection->image) {
            Storage::disk('public')->delete($aboutSection->image);
        }

        $aboutSection->delete();

        return redirect()->route('admin.about.index')->with('success', 'Section deleted.');
    }
}