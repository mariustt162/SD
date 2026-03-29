<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'student' => [
                'first_name' => 'Marius',
                'last_name' => 'Taurosevičius',
                'group' => 'PIT-23-NL',
            ],
        ]);
    }
}
