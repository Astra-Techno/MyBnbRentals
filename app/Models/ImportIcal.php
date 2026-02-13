<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportIcal extends Model
{
    use HasFactory;
    protected $fillable = [
        'property_id',
        'ical_link',
        'next_ical_link',
    ];
}
