<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    public function index()
    {
        $nama = 'Damar Infithaar';

        return view('pages.beranda', [
            'nama' => $nama
        ]);
    }
}

