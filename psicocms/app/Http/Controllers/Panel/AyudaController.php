<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AyudaController extends Controller
{
    public function __invoke(): View
    {
        return view('panel.ayuda.index');
    }
}
