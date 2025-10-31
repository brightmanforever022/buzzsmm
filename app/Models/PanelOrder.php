<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanelOrder extends Model
{
    protected $connection = 'primary';
    use HasFactory;

    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = PANEL_ORDER_TABLE;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'plan_id',
        'ids',
        'uid',
        'parent_website_id',
        'charge',
        'type',
        'cust_id',
        'domain',
        'currency',
        'username',
        'password',
        'renewal_date',
        'changed',
        'created',
    ];
}
