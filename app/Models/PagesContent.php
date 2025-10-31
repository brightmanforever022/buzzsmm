<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagesContent extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pages_content';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ["page_id", "website_id", "custom_page_name", "custom_page_url", "page_content", "page_content_top", "page_content_bottom", "content_place", "page_type", "seo_page_title", "meta_keywords", "meta_description", "meta_robots", "custom_header", "visibility"];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    public function pages()
    {
        return $this->belongsTo(Pages::class, 'page_id', 'page_id');
    }
}
