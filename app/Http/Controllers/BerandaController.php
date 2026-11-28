<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    public function index()
    {
        $nama = 'Jon';

        return view('pages.beranda', [
            'nama' => $nama
        ]);
    }
}

