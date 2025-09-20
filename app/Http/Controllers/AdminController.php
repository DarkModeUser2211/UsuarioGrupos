<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function compras()
    {
        return view('admin.compras');
    }

    public function ventas()
    {
        return view('admin.ventas');
    }

    public function clientes()
    {
        return view('admin.clientes');
    }

    public function inventario()
    {
        return view('admin.inventario');
    }
}
