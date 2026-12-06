<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HowtoController extends Controller
{
    public function __invoke(): View
    {
        return view('howto.show', [
            'assetBase' => asset('templates/art-deco'),
        ]);
    }
}
