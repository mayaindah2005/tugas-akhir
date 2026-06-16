<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BarangController extends Controller
{
    public function index(){
        return view('admin.barang.index');
    }

    public function create(){
        return view('admin.barang.create');
    }

    public function store(){}
    public function edit($id){}
    public function update($id){}
    public function delete($id){}
}