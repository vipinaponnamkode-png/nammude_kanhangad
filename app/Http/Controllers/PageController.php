<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }
public function news()
    {
        $news = News::where('status', 'published')
                    ->latest()
                    ->paginate(10);

        return view('pages.news', compact('news'));
    }


    public function about()
    {
        return view('pages.about');
    }

    public function monuments()
    {
        return view('pages.monuments');
    }

    public function offices()
    {
        return view('pages.offices');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
