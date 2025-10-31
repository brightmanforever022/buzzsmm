<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignupSocialFields extends Model
{
    use HasFactory;
    
    protected $table = "signup_social_fields";
    protected $fillable = ['website_id', 'name', 'series_no', 'required'];
}
