<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alert;
use App\Models\Banner;

class AlertController extends Controller
{
    public function index()
    {
        // return active banners ordered by `order`
        $banners = Banner::where('is_active', 1)->orderBy('order')->get();

        // Render banners on the public Alerts page
        return view('pages.alerts', [
            'banners' => $banners,
        ]);
    }

    public function manage()
    {
        return view('alerts.manage', [
            'alerts' => Alert::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        Alert::create($request->only('title','message','level'));
        return back();
    }
}
