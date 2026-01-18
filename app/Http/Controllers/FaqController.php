<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return \App\Models\Faq::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();
    }
}
