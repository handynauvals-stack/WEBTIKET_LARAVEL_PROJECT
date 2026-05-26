<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function handle(Request $request)
    {
        $userId = Session::get('user_id');
        $action = $request->input('action', '');

        if ($action === 'add') {
            $title = trim($request->input('title', ''));
            $time  = trim($request->input('time', ''));
            $price = trim($request->input('price', ''));

            if ($title === '' || $time === '' || $price === '') {
                return response()->json(['success' => false, 'message' => 'Data tidak lengkap.']);
            }

            Booking::create([
                'user_id'      => $userId,
                'movie_title'  => $title,
                'movie_time'   => $time,
                'booking_date' => now()->toDateString(),
                'price'        => $price,
            ]);

            $count = Booking::where('user_id', $userId)->count();
            return response()->json(['success' => true, 'cart_count' => $count]);
        }

        if ($action === 'count') {
            $count = Booking::where('user_id', $userId)->count();
            return response()->json(['success' => true, 'cart_count' => $count]);
        }

        if ($action === 'clear') {
            Booking::where('user_id', $userId)->delete();
            return response()->json(['success' => true, 'cart_count' => 0]);
        }

        if ($action === 'delete_one') {
            $bookingId = (int) $request->input('booking_id', 0);
            Booking::where('id', $bookingId)->where('user_id', $userId)->delete();
            $count = Booking::where('user_id', $userId)->count();
            return response()->json(['success' => true, 'cart_count' => $count]);
        }

        if ($action === 'delete_account') {
            Booking::where('user_id', $userId)->delete();
            User::destroy($userId);
            Session::flush();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Action tidak dikenal.']);
    }
}
