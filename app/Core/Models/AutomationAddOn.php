<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class AutomationAddOn
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $automationId
 * @property  int $addOnId
 * @property  string $alias
 * @property  int $x
 * @property  int $y
 */
class AutomationAddOn extends Model
{
    /** 
     * automation_add_ons
     * @type string
    */
    const TABLE_NAME = "automation_add_ons";

    /** 
     * id field 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * automation_id field 
     * @field $automationId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_AUTOMATION_ID = "automation_id";

    /** 
     * add_on_id field 
     * @field $addOnId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ADD_ON_ID = "add_on_id";

    /** 
     * alias field 
     * @field $alias
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_ALIAS = "alias";

    /** 
     * x field 
     * @field $x
     * @type int
     * @mysqlType integer
    */
    const TABLE_FIELD_X = "x";

    /** 
     * y field 
     * @field $y
     * @type int
     * @mysqlType integer
    */
    const TABLE_FIELD_Y = "y";

    public $timestamps = false;

    /**
     * @field automationId
     * @table automations
     * @referenceField id 
     * Many To One
    */
    public function automation(): BelongsTo
    {
        return $this->belongsTo(Automation::class);
    }

    /**
     * @field addOnId
     * @table add_ons
     * @referenceField id 
     * Many To One
    */
    public function addOn(): BelongsTo
    {
        return $this->belongsTo(AddOn::class);
    }


    public function automationAddOnOption()
    {
        return $this->hasMany(AutomationAddOnOption::class);
    }


}
