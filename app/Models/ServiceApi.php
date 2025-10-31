<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceApi extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */

    public $timestamps = false;
    
    protected $table = SERVICE_API_TABLE;

}
