<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'admin') {
            return view('dashboard.admin');
        }

        if ($user->role == 'coordenador') {
            return view('dashboard.coordenador');
        }

        return view('dashboard.professor');
    }
}
