<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class KasirController extends Controller
{
    public function index()
    {
        return view('admin.kasirs.index');
    }
}