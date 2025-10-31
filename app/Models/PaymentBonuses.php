<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentBonuses extends Model
{
    protected $connection = 'mysql';
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'payments_bonus';

    public $timestamps = false;

    protected $primaryKey = 'bonus_id';
}
