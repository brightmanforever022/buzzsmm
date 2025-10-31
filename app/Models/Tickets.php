<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tickets extends Model {

    protected $connection = 'mysql';

    protected $table = 'tickets';
    protected $primaryKey = 'primary_ticket_id';
    public $timestamps = false; // Assuming you don't have created_at and updated_at columns
    protected $fillable = [
        'ticket_id',
        'website_id',
        'client_id',
        'subject',
        'time',
        'lastupdate_time',
        'client_new',
        'status',
        'support_new',
        'canmessage',
        'ticket_preview_image'
    ];
    protected $casts = [
        'time' => 'datetime',
        'lastupdate_time' => 'datetime',
    ];
}
