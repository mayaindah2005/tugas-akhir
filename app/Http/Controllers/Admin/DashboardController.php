<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function admin()
    {
        dd(Auth::check());
    }

    public function guru()
    {
        return view('guru.dashboard');
    }
}