<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
// use PragmaRX\Google2FALaravel\Google2FA;

class User extends Authenticatable
{
    protected $connection = 'mysql';
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = CLIENT_TABLE;
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'primary_client_id';

    public $timestamps = false;
    const CREATED_AT = 'register_date';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'debit_limit',
        'client_id',
        'telephone',
        'register_date',
        'apikey',
        'affiliate_id',
        'referral_id',
        'payments_access',
        'website_id',
        'username',
        'login_date',
        'login_ip',
        'google2fa_secret',
        'qrCode',
        'whatsapp',
        'skype',
        'website',
        'first_last_name',
        'phone',
        'telegram',
        'currency',
        'google_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    // public function newQuery() {
    //     return parent::newQuery()
    //         ->where('type', '=', 'user');
    // }

    // public function setGoogle2faSecretAttribute($value)
    // {
    //      $this->attributes['google2fa_secret'] = encrypt($value);
    // }

    // public function getGoogle2faSecretAttribute($value)
    // {
    //     return decrypt($value);
    // }

    static function countRates($client_id)
    {
        // $row  = $conn->prepare("SELECT *,clients_price.service_price as client_price FROM clients_price LEFT JOIN services ON services.service_id = clients_price.service_id RIGHT JOIN categories ON categories.category_id = services.category_id WHERE clients_price.client_id=:id && clients_price.website_id=:web_id ");
        // $row-> execute(array("id"=>$client,"web_id"=>WEBSITE_ID));
        // $validate = $row->rowCount();
        // return $validate;

        $customRates = ClientPrice::where([CLIENT_PRICE_TABLE.'.client_id' => $client_id, CLIENT_PRICE_TABLE.'.website_id' => WEBSITE_ID])
            ->leftJoin(SERVICES_TABLE.' as service_table', 'service_table.service_id', '=', CLIENT_PRICE_TABLE.'.service_id')
            ->leftJoin(CATEGORY_TABLE.' as category_table', 'category_table.category_id', '=', 'service_table.category_id')
            ->get()->count();
        return $customRates;
    }

}
