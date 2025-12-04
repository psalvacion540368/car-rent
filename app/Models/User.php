<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tblusers';
    protected $primaryKey = 'id';

    protected $fillable = [
        'FullName', 'EmailId', 'Password', 'ContactNo', 'dob', 'Address', 'City', 'Country'
    ];

    protected $hidden = ['Password']; // Hide password in JSON responses

    // Relationship: A user has many testimonials
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class, 'UserEmail', 'EmailId');
    }

    // Override to use EmailId as the username for auth (if needed)
    public function getAuthIdentifierName()
    {
        return 'EmailId';
    }
}