<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientPrice extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = CLIENT_PRICE_TABLE;

    protected $fillable = ['website_id','client_id','service_id','service_price','client_price_type','price_percent'];

    public $timestamps = false;
}
