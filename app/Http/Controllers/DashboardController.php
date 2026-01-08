<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UnitRumah;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUnit = UnitRumah::count();
        $unitTerisi = UnitRumah::whereNotNull('user_id')->count();
        $unitKosong = UnitRumah::whereNull('user_id')->count();

        return view('dashboard', compact('totalUnit', 'unitTerisi', 'unitKosong'));
    }
}
