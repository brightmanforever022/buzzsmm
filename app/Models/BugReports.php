<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BugReports extends Model
{
    protected $connection = 'primary';
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'bug_reports';

    public $timestamps = false;

    protected $primaryKey = 'bug_id';
}
