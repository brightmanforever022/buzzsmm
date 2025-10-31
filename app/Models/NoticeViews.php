<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeViews extends Model
{
    protected $connection = 'mysql';
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notice_views';

    public $timestamps = false;

    protected $primaryKey = 'notice_view_id';
}
