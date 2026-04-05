<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function change(Request $request)
    {
        $theme = $request->theme;

        // Vérifier que le thème est valide
        $themes = ['cyber', 'theme-light', 'theme-blue'];

        if (in_array($theme, $themes)) {
            session(['theme' => $theme]);
        }

        return back();
    }
}