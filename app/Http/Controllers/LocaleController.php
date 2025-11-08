<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        $supported = ['fr','en','ar'];
        if (!in_array($locale, $supported, true)) {
            $locale = 'fr';
        }
        $request->session()->put('locale', $locale);
        app()->setLocale($locale);
        return back();
    }
}










