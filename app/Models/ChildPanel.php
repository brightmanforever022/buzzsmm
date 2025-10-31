<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildPanel extends Model
{
    protected $connection = 'primary';
    use HasFactory;

    public $timestamps = false;
    
    /**
    * The table associated with the model.
    *
    * @var string
    */
   protected $table = "childpanels";

   /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'status'
    ];
}
