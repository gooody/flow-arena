<?php

namespace App\Core\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class User
 * @package App\Core\Models
 *
 * @property  $int $id
 * @property  $bool $active
 * @property  $string $name
 * @property  $string $last_name
 * @property  $string $email
 * @property  $timestamp|null $email_verified_at
 * @property  $string $password
 * @property  $string $remember_token
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /** 
     * users
     * @type string
    */
    const TABLE_NAME = "users";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * active, User active status
     * @type boolean
     * @mysqlType boolean
    */
    const TABLE_FIELD_ACTIVE = "active";

    /** 
     * email, User email address
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_EMAIL = "email";

    /** 
     * email_verified_at, Email verification timestamp
     * @type string
     * @mysqlType timestamp
    */
    const TABLE_FIELD_EMAIL_VERIFIED_AT = "email_verified_at";

    /** 
     * last_name, User last name
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_LAST_NAME = "last_name";

    /** 
     * name, User first name
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_NAME = "name";

    /** 
     * password, User password hash
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_PASSWORD = "password";

    /** 
     * remember_token, Remember me token
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_REMEMBER_TOKEN = "remember_token";


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        self::TABLE_FIELD_NAME,
        self::TABLE_FIELD_EMAIL,
        self::TABLE_FIELD_PASSWORD,

        self::TABLE_FIELD_ACTIVE,
        self::TABLE_FIELD_LAST_NAME,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        self::TABLE_FIELD_PASSWORD,
        self::TABLE_FIELD_REMEMBER_TOKEN,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function userSetting()
    {
        return $this->hasMany(UserSetting::class);
    }

    public function userGroupMembership()
    {
        return $this->hasMany(UserGroupMembership::class);
    }
    
    public function automation()
    {
        return $this->hasMany(Automation::class);
    }
}
