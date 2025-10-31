<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientCategory extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "clients_category";
}
