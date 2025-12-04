<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Testimonial;

class IndexController extends Controller
{
    public function index()
    {
        // Fetch vehicles with their brands (eager loading for performance)
        $vehicles = Vehicle::with('brand')->get();

        // Fetch testimonials with their users, where status is active (1)
        $testimonials = Testimonial::with('user')->where('status', 1)->get();

        // Pass data to the view
        return view('index', compact('vehicles', 'testimonials'));
    }
}