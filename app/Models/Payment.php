<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{User, PaymentMethod};

class Payment extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'payments';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'primary_payment_id';
    public $timestamps = false;
	/**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'payment_id',
    'client_id',
    'client_balance',
    'payment_amount',
    'payment_privatecode',
    'payment_method',
    'payment_status',
    'payment_delivery',
    'payment_note',
    'payment_mode',
    'payment_create_date',
    'payment_update_date',
    'payment_ip',
    'payment_extra',
    'payment_bank',
    'memo'
];
	
	protected $casts = [
        'payment_create_date' => 'datetime',
        'payment_update_date' => 'datetime',
    ];

    public function user() {
        return $this->hasOne(User::class, 'client_id', 'client_id');
    }
    public function get_payment_method() {
        return $this->hasOne(PaymentMethod::class, 'id', 'payment_method');
    }

    
}