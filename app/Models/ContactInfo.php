<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    use HasFactory;

    protected $table = 'contact_info';

    protected $fillable = [
        'address',
        'phone',
        'whatsapp',
        'email',
        'opening_hours',
        'social_links',
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'social_links'  => 'array',
    ];
}
