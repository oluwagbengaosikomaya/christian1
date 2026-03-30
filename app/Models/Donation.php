<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'project_id',
        'donor_id',
        'payment_amount',
        'payment_status',
        'reference_no',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }
}
