<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethodDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = PAYMENT_METHOD_DETAIL_TABLE;

    /**
     * The database connection to use.
     *
     * @var string
     */
    protected $connection = 'mysql';

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = ['method_extras' => 'array'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'website_id',
        'method_id',
        'method_min',
        'method_max',
        'method_type',
        'method_extras',
        'method_line',
    ];

    /**
     * Disable timestamps.
     */
    const CREATED_AT = null;
    const UPDATED_AT = null;

    /**
     * Relationship to the payment_methods table.
     */
    public function method()
    {
        return $this->belongsTo(PaymentMethod::class, 'method_id', 'id');
    }
}
