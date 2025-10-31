<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $connection = 'mysql';
    public  $timestamps = false;
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "payouts";
    
    protected $fillable =['payout_id ','client_id','website_id','payout_amount','status','mode','updated','created'];
}
