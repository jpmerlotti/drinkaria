<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterestProposal extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'voted_dates',
        'offers_hosting',
        'hosting_address',
        'hosting_capacity',
        'is_event_request',
        'requested_event_date',
        'requested_event_details',
    ];

    protected $casts = [
        'voted_dates' => 'array',
        'offers_hosting' => 'boolean',
        'is_event_request' => 'boolean',
        'requested_event_date' => 'date',
        'hosting_capacity' => 'integer',
    ];
}
