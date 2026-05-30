<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand_name',
        'subtitle',
        'description',
        'address',
        'city',
        'phone',
        'whatsapp',
        'email',
        'maps_url',
        'business_hours',
        'founded_year',
        'meta_title',
        'meta_description',
    ];
}
