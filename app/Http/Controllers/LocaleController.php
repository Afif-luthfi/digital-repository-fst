<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function set(Request $request, string $locale)
    {
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        session(['locale' => $locale]);
        app()->setLocale($locale);

        if ($request->user() !== null) {
            $request->user()->forceFill(['preferred_lang' => $locale])->save();
        }

        return back();
    }
}
