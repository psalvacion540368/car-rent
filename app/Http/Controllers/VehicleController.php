<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use App\Models\Booking;

class VehicleController extends Controller
{
    public function show($vhid)
    {
        // Fetch the vehicle with its brand
        $vehicle = Vehicle::with('brand')->findOrFail($vhid);

        // Optional: Check if user is logged in for booking form
        $user = Auth::user();

        return view('vehicle-details', compact('vehicle', 'user'));
    }

    public function book(Request $request, $vhid)
    {
        // Validate and create a booking (if user is logged in)
        $request->validate([
            'fromdate' => 'required|date',
            'todate' => 'required|date|after:fromdate',
            'message' => 'nullable|string|max:255',
        ]);

        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to book a vehicle.');
        }

        Booking::create([
            'userEmail' => Auth::user()->EmailId,
            'VehicleId' => $vhid,
            'FromDate' => $request->fromdate,
            'ToDate' => $request->todate,
            'message' => $request->message,
            'Status' => 0, // Not confirmed yet
        ]);

        return redirect()->back()->with('success', 'Booking request submitted successfully!');
    }
}