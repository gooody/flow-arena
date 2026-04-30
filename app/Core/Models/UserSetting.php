<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserSetting
 * @package App\Core\Models
 *
 * @property int $id
 * @property int $user_id
 * @property string $key
 * @property string $value
 */
class UserSetting extends Model
{
    /** 
     * user_settings
     * @type string
    */
    const TABLE_NAME = "user_settings";

    /** 
     * Primary key ID
     * @field $id
     * @type int
     * @mysqlType unsignedBigInteger
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * User ID foreign key
     * @field $user_id
     * @type int
     * @mysqlType unsignedBigInteger
    */
    const TABLE_FIELD_USER_ID = "user_id";

    /** 
     * Settings key
     * @field $key
     * @type string
     * @mysqlType string(40)
    */
    const TABLE_FIELD_KEY = "key";

    /** 
     * Settings value
     * @field $value
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_VALUE = "value";

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        self::TABLE_FIELD_USER_ID,
        self::TABLE_FIELD_KEY,
        self::TABLE_FIELD_VALUE,
    ];

    /**
     * @field user_id
     * @table users
     * @referenceField id
     * Many To One
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
