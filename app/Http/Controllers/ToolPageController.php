<?php

namespace App\Http\Controllers;

use App\Support\ToolPages;
use Illuminate\Contracts\View\View;

class ToolPageController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        $id = ToolPages::idForSlug($slug, $locale);
        abort_if($id === null, 404);

        return view('tool', ['id' => $id, 'page' => trans("pages.$id")]);
    }
}
