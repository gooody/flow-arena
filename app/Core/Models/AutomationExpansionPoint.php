<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class AutomationExpansionPoint
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $automationId
 * @property  int $fromAutomationAddOnId
 * @property  int $toAutomationAddOnId
 * @property  int $x
 * @property  int $y
 * @property  string $key
 */
class AutomationExpansionPoint extends Model
{
    /** 
     * automation_expansion_points
     * @type string
    */
    const TABLE_NAME = "automation_expansion_points";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * automation_id 
     * @field $automationId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_AUTOMATION_ID = "automation_id";

    /** 
     * from_automation_add_on_id 
     * @field $fromAutomationAddOnId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_FROM_AUTOMATION_ADD_ON_ID = "from_automation_add_on_id";

    /** 
     * to_automation_add_on_id 
     * @field $toAutomationAddOnId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_TO_AUTOMATION_ADD_ON_ID = "to_automation_add_on_id";

    /** 
     * x 
     * @field $x
     * @type int
     * @mysqlType integer
    */
    const TABLE_FIELD_X = "x";

    /** 
     * y 
     * @field $y
     * @type int
     * @mysqlType integer
    */
    const TABLE_FIELD_Y = "y";

    /** 
     * key 
     * @field $key
     * @type string
     * @mysqlType varchar(60)
    */
    const TABLE_FIELD_KEY = "key";

    /** 
     * label 
     * @field $label
     * @type string
     * @mysqlType varchar(60)
    */
    const TABLE_FIELD_LABEL = "label";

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
     * @field fromAutomationAddOnId
     * @table automation_add_ons
     * @referenceField id
     * Many To One
    */
    public function fromAutomationAddOn(): BelongsTo
    {
        return $this->belongsTo(AutomationAddOn::class, 'from_automation_add_on_id');
    }

    /**
     * @field toAutomationAddOnId
     * @table automation_add_ons
     * @referenceField id
     * Many To One
    */
    public function toAutomationAddOn(): BelongsTo
    {
        return $this->belongsTo(AutomationAddOn::class, 'to_automation_add_on_id');
    }
}
