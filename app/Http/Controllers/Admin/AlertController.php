<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAlertRequest;
use App\Http\Requests\UpdateAlertRequest;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::latest()->paginate(20);
        return view('admin.alerts.index', compact('alerts'));
    }

    public function create()
    {
        return view('admin.alerts.create');
    }

    public function store(StoreAlertRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        Alert::create($data);
        return redirect()->route('admin.alerts.index')->with('success', 'Alert created.');
    }

    public function edit(Alert $alert)
    {
        return view('admin.alerts.edit', compact('alert'));
    }

    public function update(UpdateAlertRequest $request, Alert $alert)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $alert->update($data);
        return redirect()->route('admin.alerts.index')->with('success', 'Alert updated.');
    }

    public function toggle(Alert $alert)
    {
        $alert->is_active = !$alert->is_active;
        $alert->save();
        return back()->with('success', 'Alert status updated.');
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();
        return redirect()->route('admin.alerts.index')->with('success', 'Alert deleted.');
    }
}