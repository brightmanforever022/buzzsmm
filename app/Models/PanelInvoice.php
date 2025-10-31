<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanelInvoice extends Model
{
    protected $connection = 'primary';
    use HasFactory;

    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "panel_invoices";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ids',
        'order_id',
        'uid',
        'invoice_description',
        'invoice_charge',
        'create_cpanel',
        'changed',
        'created',
    ];
}
