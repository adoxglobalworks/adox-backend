<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInformation extends Model
{
    protected $table = 'contact_informations';

    protected $fillable = [
        'office_name',
        'office_address',
        'map_url',
        'phone_number',
        'email_address',
        'whatsapp_number',
        'support_email',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
