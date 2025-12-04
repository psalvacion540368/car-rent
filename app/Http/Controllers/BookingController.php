<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Booking;

class MyBookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Protects the route (replaces session check)
    }

    public function index()
    {
        // Get the authenticated user
        $user = Auth::user();

        // Fetch bookings for the user, with vehicle and brand details (eager loading)
        $bookings = Booking::with(['vehicle.brand'])
            ->where('userEmail', $user->EmailId)
            ->get();

        // Pass data to the view
        return view('my-booking', compact('user', 'bookings'));
    }
}