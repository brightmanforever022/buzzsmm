<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Clients extends Authenticatable
{
    protected $connection = 'mysql';

    protected $table = 'clients';
    
    protected $primaryKey = 'primary_client_id';

    protected $fillable = [
        'client_id',
        'website_id',
        'name',
        'email',
        'username',
        'password',
        'type',
        'telephone',
        'balance',
        'balance_type',
        'debit_limit',
        'spent',
        'register_date',
        'login_date',
        'login_ip',
        'apikey',
        'tel_type',
        'email_type',
        'client_type',
        'access',
        'payments_access',
        'lang',
        'timezone',
        'affiliate_id',
        'referral_id',
        'total_visits',
        'pending_referrals',
        'successful_referrals',
        'affiliate_status',
        'available_earnings',
        'total_earnings',
        'total_commission',
        'referral_payments',
        'broadcast_msg',
        'theme_mode',
        'currency',
        'whatsapp',
        'skype',
        'website',
        'first_last_name',
        'phone',
        'telegram',
        'google_id',   // new column
        'avatar'       //new column
    ];

    protected $casts = [
        'register_date' => 'datetime',
        'login_date' => 'datetime',
    ];

    public $timestamps = false;

    protected $hidden = [
        'password', // hides password 
    ];
}
