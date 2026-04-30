<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class UserGroup
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  bool $active
 * @property  string $title
 */
class UserGroup extends Model
{
    /** 
     * user_groups
     * @type string
    */
    const TABLE_NAME = "user_groups";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * active 
     * @field $active
     * @type bool
     * @mysqlType tinyint(1)
    */
    const TABLE_FIELD_ACTIVE = "active";

    /** 
     * title 
     * @field $title
     * @type string
     * @mysqlType varchar(255)
    */
    const TABLE_FIELD_TITLE = "title";

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        self::TABLE_FIELD_ACTIVE,
        self::TABLE_FIELD_TITLE,
    ];


    /**
     * @table user_groups
     * One To Many
    */
    public function userGroupPermission()
    {
        return $this->hasMany(UserGroupPermission::class);
    }

    /**
     * @table user_group_addons
     * One To Many
    */
    public function userGroupAddOn()
    {
        return $this->hasMany(UserGroupAddOn::class);
    }

}
