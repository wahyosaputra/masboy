<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function ownerDashboard()
    {
        return view('owner.dashboard');
    }

    public function kasirDashboard()
    {
        return redirect('/kasir/pesanan');
    }
}
