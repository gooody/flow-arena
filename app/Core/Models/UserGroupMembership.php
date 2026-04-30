<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserGroupMembership
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $userId
 * @property  int $userGroupId
 */
class UserGroupMembership extends Model
{
    /** 
     * user_group_memberships
     * @type string
    */
    const TABLE_NAME = "user_group_memberships";

    /** 
     * id field 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * user_id field 
     * @field $userId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_USER_ID = "user_id";

    /** 
     * user_group_id field 
     * @field $userGroupId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_USER_GROUP_ID = "user_group_id";

    public $timestamps = false;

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

    /**
     * @field user_group_id
     * @table user_groups
     * @referenceField id 
     * Many To One
    */
    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }
}
