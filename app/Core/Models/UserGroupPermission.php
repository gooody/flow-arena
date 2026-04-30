<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;

/**
 * Class UserGroupPermission
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $userGroupId
 * @property  string $permission
 */
class UserGroupPermission extends Model
{
    /** 
     * user_group_permissions
     * @type string
    */
    const TABLE_NAME = "user_group_permissions";

    /** 
     * id field description 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * userGroupId field description 
     * @field $userGroupId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_USER_GROUP_ID = "user_group_id";

    /** 
     * permission field description 
     * @field $permission
     * @type string
     * @mysqlType varchar(30)
    */
    const TABLE_FIELD_PERMISSION = "permission";

    public $timestamps = false;

    /**
     * @field userGroupId
     * @table user_groups
     * @referenceField id
     * Many To One
    */
    public function userGroup()
    {
        return $this->hasOne(UserGroup::class);
    }
}

