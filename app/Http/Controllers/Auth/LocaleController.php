<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(string $locale, Request $request)
    {
        if (!in_array($locale, ['sq', 'en'])) {
            $locale = 'sq';
        }

        session(['locale' => $locale]);

        if (auth()->check()) {
            auth()->user()->update(['language' => $locale]);
        }

        app()->setLocale($locale);

        return back();
    }
}
