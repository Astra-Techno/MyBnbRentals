<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Insurance extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'insurances';
    protected $fillable = [
        'insurance_name',
        'property_id',
        'booking_info_id',
        'payment_date',
        'start_date',
        'end_date',
        'check_in',
        'check_out',
        'details',
        'cancel_details'
    ];
    
    public function property_name() {
        return $this->belongsTo(PropertyListing::class,'property_id','id');
    }
}
