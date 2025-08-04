<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(): View
    {

        $data = [
            'name' => 'Nancy',
            'age' => 10,
            'hobbies' => [
                'Jugar',
                'Dibujar',
                'Leer',
                'Cantar',
                'Nadar'
            ]
        ];

        return view('about', compact('data'));
    }
}
