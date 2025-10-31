<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkTask extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'task_id';

    public $timestamps = false;
    const CREATED_AT = 'task_create_date';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'task_type',
        'website_id',
        'task_extras',
        'task_status',
        'task_create_date'
    ];
}
