<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $connection = 'primary';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = CURRENCY_TABLE;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'currency_id';
}
