<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Logique d'inscription à la newsletter
        // À implémenter plus tard (table newsletter_abonnes)

        return back()->with('success', 'Merci de vous être inscrit à notre newsletter !');
    }
}