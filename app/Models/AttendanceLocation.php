<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'label',
        'address',
        'latitude',
        'longitude',
        'radius_meters',
    ];

    public function branch()
    {
        return $this->belongsTo(User::class, 'branch_id');
    }
}
