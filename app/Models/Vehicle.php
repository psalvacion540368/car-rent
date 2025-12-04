<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'tblvehicles';
    protected $primaryKey = 'id'; // Default, but explicit for clarity

    // Map custom timestamps if needed (optional, as Laravel uses created_at/updated_at)
    const CREATED_AT = 'RegDate';
    const UPDATED_AT = 'UpdationDate';

    protected $fillable = [
        'VehiclesTitle', 'VehiclesBrand', 'VehiclesOverview', 'PricePerDay', 'FuelType',
        'ModelYear', 'SeatingCapacity', 'Vimage1', 'Vimage2', 'Vimage3', 'Vimage4', 'Vimage5',
        'AirConditioner', 'PowerDoorLocks', 'AntiLockBrakingSystem', 'BrakeAssist',
        'PowerSteering', 'DriverAirbag', 'PassengerAirbag', 'PowerWindows', 'CDPlayer',
        'CentralLocking', 'CrashSensor', 'LeatherSeats'
    ];

    // Relationship: A vehicle belongs to a brand
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'VehiclesBrand');
    }
}