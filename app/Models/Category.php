<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Services;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = CATEGORY_TABLE;
    protected $primaryKey = 'category_id';

    const CREATED_AT = null;
    const UPDATED_AT = null;

	public function getServiceByCategory(){
		return $this->hasMany(Services::class,'category_id');
	}
}
