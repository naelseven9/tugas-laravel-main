<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function index()
    {
        return view('components.admin.kontak', [
            'title' => 'Kontak Admin',
            'email' => 'Maximillianmikhael7@gmail.com',
            'instagram' => 'naelbumbum',
            'whatsapp' => '+62 88227727595'
        ]);
    }
}
