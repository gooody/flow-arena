<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Class Automation
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $userId
 * @property  string $title
 * @property  int $status
 * @property  string $image
 * @property  \Carbon\Carbon $createdAt
 * @property  \Carbon\Carbon $updatedAt
 */
class Automation extends Model
{
    /** 
     * automations
     * @type string
    */
    const TABLE_NAME = "automations";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * user_id 
     * @field $userId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_USER_ID = "user_id";

    /** 
     * add_on_alias 
     * @field $add_on_alias
     * @type string
     * @mysqlType varchar
    */
    const TABLE_FIELD_ADD_ON_ALIAS  = "add_on_alias";

    /** 
     * title 
     * @field $title
     * @type string
     * @mysqlType varchar
    */
    const TABLE_FIELD_TITLE = "title";

    /** 
     * status 
     * @field $status
     * @type int
     * @mysqlType tinyint unsigned
    */
    const TABLE_FIELD_STATUS = "status";

    /** 
     * image 
     * @field $image
     * @type string
     * @mysqlType varchar
    */
    const TABLE_FIELD_IMAGE = "image";

    /** 
     * initial_automation_add_on_id 
     * @field $initial_automation_add_on_id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_INITIAL_AUTOMATION_ADD_ON_ID = "initial_automation_add_on_id";

    /** 
     * created_at 
     * @field $createdAt
     * @type \Carbon\Carbon
     * @mysqlType timestamp
    */
    const TABLE_FIELD_CREATED_AT = "created_at";

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            
            // creating uniqid
            do {
                $uniqid = uniqid();
            } while (self::where('uniqid', $uniqid)->exists());
            $model->uniqid = $uniqid;
        });

    }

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


    public function automationAddOn()
    {
        return $this->hasMany(AutomationAddOn::class);
    }

    public function automationExpansionPoint()
    {
        return $this->hasMany(AutomationExpansionPoint::class);
    }

    public function automationAddOnOption()
    {
        return $this->hasMany(AutomationAddOnOption::class);
    }

    public function automationInitialAddOnOption()
    {
        return $this->automationAddOnOption()
                ->where(AutomationAddOnOption::TABLE_FIELD_AUTOMATION_ADD_ON_ID, $this->initial_automation_add_on_id);
    }
    
}
