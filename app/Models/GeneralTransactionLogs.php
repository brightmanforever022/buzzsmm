<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralTransactionLogs extends Model
{
    protected $connection = 'mysql';
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'general_transaction_logs';

    public $timestamps = false;
}
