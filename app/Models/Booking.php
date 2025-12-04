<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'tblbooking';
    protected $primaryKey = 'id';

    protected $fillable = [
        'userEmail', 'VehicleId', 'FromDate', 'ToDate', 'message', 'Status', 'PostingDate'
    ];

    // Relationship: A booking belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'userEmail', 'EmailId');
    }

    // Relationship: A booking belongs to a vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'VehicleId');
    }
}