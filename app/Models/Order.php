<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{Services, ServiceApi, User};

class Order extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = ORDER_TABLE;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'primary_order_id';

    static function orderStatus($statu) {
        switch ($statu) {
            case 'limit':
                $statu  = "Subscription's limit reached";
            break;
            case 'active':
                $statu  = "Active";
            break;
            case 'completed':
                $statu  = "Completed";
            break;
            case 'paused':
                $statu  = "Paused";
            break;
            case 'canceled':
                $statu  = "Cancelled";
            break;
            case 'processing':
                $statu  = "Processing";
            break;
            case 'expired':
                $statu  = "Expired";
            break;
        }
        return $statu;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_detail',
        'order_start',
        'order_finish',
        'order_remains',
        'order_status',
		'order_error',
        'api_charge',
        'order_profit',
        'order_complete',
        "client_id",
        "api_orderid",
        "service_id",
        "order_quantity",
        "order_charge",
        "order_url",
        "order_create",
        "order_extras",
        "last_check",
        "order_api",
        "api_serviceid",
        "dripfeed_id",
        "api_currencycharge",
        "website_id",
		"order_id",
		"dripfeed",
		"dripfeed_totalcharges",
		"dripfeed_runs",
		"dripfeed_interval",
		"dripfeed_totalquantity",
		"dripfeed_delivery",
		"order_profit",
		"subscriptions_status",
		"subscriptions_type",
		"subscriptions_username",
		"subscriptions_posts",
		"subscriptions_delay",
		"subscriptions_min",
		"subscriptions_max",
		"subscriptions_expiry",
		"order_where",
        "refill_order_id",
        "refill_data",
        "is_refill"
    ];

    // protected static function booted()
    // {
    //     static::created(function ($order) {
    //         $order->order_id = $order->primary_order_id;
    //         $order->saveQuietly(); 
    //     });
    // }

    public function service_api()
    {
        return $this->belongsTo(ServiceApi::class, 'service_id', 'id');
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id', 'service_id');
    }

    public function clients()
    {
        return $this->belongsTo(User::class, 'client_id', 'client_id');
    }
}
