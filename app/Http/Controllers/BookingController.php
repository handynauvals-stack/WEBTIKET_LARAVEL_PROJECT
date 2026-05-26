<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Session;

class BookingController extends Controller
{
    public function index()
    {
        $userId   = Session::get('user_id');
        $bookings = Booking::where('user_id', $userId)->orderBy('created_at')->get();
        $total    = $bookings->sum(fn($b) => (int) preg_replace('/[^0-9]/', '', $b->price));
        $cartCount = $bookings->count();
        return view('booking', compact('bookings', 'total', 'cartCount'));
    }
}
