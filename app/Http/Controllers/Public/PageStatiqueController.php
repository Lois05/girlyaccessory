<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Parametre;

class PageStatiqueController extends Controller
{
    public function aPropos()
    {
        $parametres = Parametre::pluck('valeur', 'cle')->toArray();
        return view('front.pages.a-propos', compact('parametres'));
    }

    public function cgv()
    {
        return view('front.pages.cgv');
    }

    public function mentionsLegales()
    {
        return view('front.pages.mentions-legales');
    }

    public function faq()
    {
        return view('front.pages.faq');
    }
}