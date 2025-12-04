<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $table = 'tbltestimonial';
    protected $primaryKey = 'id';

    protected $fillable = ['UserEmail', 'Testimonial', 'status'];

    // Relationship: A testimonial belongs to a user (via EmailId)
    public function user()
    {
        return $this->belongsTo(User::class, 'UserEmail', 'EmailId');
    }
}