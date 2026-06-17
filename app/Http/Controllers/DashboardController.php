<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:master|engineer');
    // }
    
    public function index()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        $users = \App\Models\User::all();
        return view('admin.users.index', compact('users'));
    }
}
