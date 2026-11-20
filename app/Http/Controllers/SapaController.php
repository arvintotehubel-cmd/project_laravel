<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Arvin Z. Tehubyuluw';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
