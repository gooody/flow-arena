<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserGroupAddOn
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $addonId
 * @property  int $userGroupId
 */
class UserGroupAddOn extends Model
{
    /** 
     * user_group_addons
     * @type string
    */
    const TABLE_NAME = "user_group_addons";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * add_on_id 
     * @field $addOnId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ADDON_ID = "add_on_id";

    /** 
     * user_group_id 
     * @field $userGroupId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_USER_GROUP_ID = "user_group_id";

    public $timestamps = false;

    /**
     * @field addonId
     * @table addons
     * @referenceField id 
     * Many To One
    */
    public function addOn(): BelongsTo
    {
        return $this->belongsTo(AddOn::class);
    }

    /**
     * @field userGroupId
     * @table user_groups
     * @referenceField id 
     * Many To One
    */
    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }
}
