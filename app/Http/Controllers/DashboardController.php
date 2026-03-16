<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // 'view' ka 'V' capital hona chahiye agar aap type-hinting use kar rahe hain
    public function dashboard(): View 
    {
        return view('dashboard.index');
    }
}