<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanelLog extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    public $timestamps = false;
    /**
    * The table associated with the model.
    *
    * @var string
    */
   protected $table = "panel_logs";
}
