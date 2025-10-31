<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Services;
use App\Models\Order;

class Refill extends Model
{
    protected $connection = 'mysql';

    public $timestamps = false;
    
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "refill";
    protected $primaryKey = 'refill_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'refill_order_id',
        'refill_api_order_id',
        'refill_client_id',
        'refill_service_id',
        'refill_mode',
        'refill_status',
        'last_updated',
        'refill_created',
        'website_id'
    ];

    public function service(){
        return $this->belongsTo(Services::class, 'refill_service_id', 'service_id');
    }

    public function order(){
        return $this->belongsTo(Order::class, 'refill_order_id', 'order_id');
    }
}
