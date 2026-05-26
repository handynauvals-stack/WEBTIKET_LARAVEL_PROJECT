<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $userId    = Session::get('user_id');
        $cartCount = Booking::where('user_id', $userId)->count();
        return view('dashboard', compact('cartCount'));
    }
}
