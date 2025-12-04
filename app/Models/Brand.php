<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'tblbrands';
    protected $primaryKey = 'id';

    const CREATED_AT = 'CreationDate';
    const UPDATED_AT = 'UpdationDate';

    protected $fillable = ['BrandName'];

    // Relationship: A brand has many vehicles
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'VehiclesBrand');
    }
}