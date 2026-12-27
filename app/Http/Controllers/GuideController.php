<?php

namespace App\Http\Controllers;

use App\Support\Guides;
use Illuminate\Contracts\View\View;

class GuideController extends Controller
{
    public function index(string $locale, string $section): View
    {
        abort_unless($section === config("pages.guides.$locale.index"), 404);

        return view('guides.index');
    }

    public function show(string $locale, string $section, string $guide): View
    {
        abort_unless($section === config("pages.guides.$locale.index"), 404);

        $id = Guides::idForSlug($guide, $locale);
        abort_if($id === null, 404);

        return view('guides.show', ['id' => $id, 'guide' => trans("guides.items.$id")]);
    }
}
