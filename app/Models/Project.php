<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cover_picture',
        'description',
        'amount',
        'location',
        'manager',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
