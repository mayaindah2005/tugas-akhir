<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index(){
        return view('admin.user.index');
    }

    public function create(){
        return view('admin.user.create');
    }

    public function store(){}
    public function delete($id){}
}