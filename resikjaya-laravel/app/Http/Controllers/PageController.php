<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function skalaKecil()
    {
        return view('pages.skala-kecil');
    }

    public function skalaBesar()
    {
        return view('pages.skala-besar');
    }
}
