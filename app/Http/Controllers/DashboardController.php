<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Camera;

class DashboardController extends Controller
{
    public function index()
    {
        $cameras = Camera::all();
        return view('dashboard', compact('cameras'));
    }
}
