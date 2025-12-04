<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // For raw queries/joins
use App\Models\Vehicle;
use App\Models\Brand;
use App\Models\Testimonial;
use App\Models\User;

class IndexController extends Controller
{
    public function index()
    {
        // Fetch vehicles joined with brands (equivalent to original SQL)
        $vehicles = DB::table('tblvehicles')
            ->join('tblbrands', 'tblbrands.id', '=', 'tblvehicles.VehiclesBrand')
            ->select('tblvehicles.VehiclesTitle', 'tblbrands.BrandName', 'tblvehicles.PricePerDay', 'tblvehicles.FuelType', 'tblvehicles.ModelYear', 'tblvehicles.id', 'tblvehicles.SeatingCapacity', 'tblvehicles.VehiclesOverview', 'tblvehicles.Vimage1')
            ->get();

        // Fetch testimonials joined with users, where status is active (1)
        $testimonials = DB::table('tbltestimonial')
            ->join('tblusers', 'tbltestimonial.UserEmail', '=', 'tblusers.EmailId')
            ->where('tbltestimonial.status', 1)
            ->select('tbltestimonial.Testimonial', 'tblusers.FullName')
            ->get();

        // Pass data to the view (using compact for clarity)
        return view('index', compact('vehicles', 'testimonials'));
    }
}
