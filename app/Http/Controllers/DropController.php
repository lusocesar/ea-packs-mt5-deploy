<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DropController extends Controller
{
    public function __invoke(Request $request): View
    {
        $drops = []; // Placeholder for future drops
        return view('drops', compact('drops'));
    }
}
