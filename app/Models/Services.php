<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ServiceApi;

class Services extends Model
{
    protected $connection = 'mysql';
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = SERVICES_TABLE;
    protected $fillable = [
        'service_id',
        'website_service_id',
        'website_id',
        'service_api',
        'api_service',
        'api_servicetype',
        'api_detail',
        'refill_detail',
        'category_id',
        'service_line',
        'service_type',
        'service_package',
        'service_name',
        'service_description',
        'service_price',
        'service_min',
        'service_max',
        'service_refill',
        'service_cancel',
        'service_dripfeed',
        'service_autotime',
        'service_autopost',
        'service_speed',
        'want_username',
        'service_secret',
        'subscription_type'
    ];
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'service_id';
    const CREATED_AT = null;
    const UPDATED_AT = null;

    static function servicePackageType($type){
        
        switch ($type) {
            case 1:
                return "Service";
                break;
            case 2:
                return "Package";
                break;
            case 3:
                return "Custom Comments";
                break;
            case 4:
                return "Custom Comments Package";
                break;
            case 5:
                return "Mentions";
                break;
            case 6:
                return "Mentions Hashtag";
                break;
            case 7:
                return "Mentions Custom List";
                break;
            case 9:
                return "Mentions User Followers";
                break;
            case 10:
                return "Mentions Media Likers";
                break;
            case 11:
                return "Subscription";
                break;
            case 16:
                return "mentions With Hashtag";
                break;
            case 17:
                return "Mentions With Hashtags";
                break;
            case 18:
                return "Subscriptions";
                break;
            case 19:
                return "SEO";
                break;
            case 20:
                return "Poll";
                break;
            case 21:
                return "Comment Replies";
                break;
            case 22:
                return "Comment Likes";
                break;
            case 23:
                return "Invites From Groups";
                break;
            default:
                return "Default";
                break;
        }
    }

    public function service_api_data()
    {
        return $this->belongsTo(ServiceApi::class, 'service_api', 'id');
    }
}
