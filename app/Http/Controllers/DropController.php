<?php

namespace App\Http\Controllers;

use App\Models\Drop;
use Illuminate\View\View;

class DropController extends Controller
{
    public function __invoke(): View
    {
        $drops = Drop::where('is_active', true)
            ->orderBy('drop_date', 'desc')
            ->get();
        return view('drops', compact('drops'));
    }
}
