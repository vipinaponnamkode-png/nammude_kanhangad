<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Office;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreOfficeRequest;
use App\Http\Requests\UpdateOfficeRequest;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::orderBy('order')->paginate(15);
        return view('admin.offices.index', compact('offices'));
    }

    public function create()
    {
        return view('admin.offices.create');
    }

    public function store(StoreOfficeRequest $request)
    {
        $data = $request->validated();
        $data['order'] = isset($data['order']) && $data['order'] !== '' ? (int)$data['order'] : 0;
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('offices','public');
        }

        Office::create($data);

        return redirect()->route('admin.offices.index')->with('success','Office created.');
    }

    public function edit(Office $office)
    {
        return view('admin.offices.edit', compact('office'));
    }

    public function update(UpdateOfficeRequest $request, Office $office)
    {
        $data = $request->validated();
        $data['order'] = isset($data['order']) && $data['order'] !== '' ? (int)$data['order'] : ($office->order ?? 0);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($office->image) Storage::disk('public')->delete($office->image);
            $data['image'] = $request->file('image')->store('offices','public');
        }

        $office->update($data);

        return redirect()->route('admin.offices.index')->with('success','Office updated.');
    }

    public function destroy(Office $office)
    {
        if ($office->image) Storage::disk('public')->delete($office->image);
        $office->delete();
        return redirect()->route('admin.offices.index')->with('success','Office deleted.');
    }
}
