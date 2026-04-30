<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class AutomationAddOnOption
 * @package App\Core\Models
 *
 * @property  int $automationId
 * @property  int $automationAddOnId
 * @property  string $option
 * @property  string $value
 */
class AutomationAddOnOption extends Model
{
    /** 
     * automation_add_on_options
     * @type string
    */
    const TABLE_NAME = "automation_add_on_options";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigInteger
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * automation_id 
     * @field $automationId
     * @type int
     * @mysqlType unsignedBigInteger
    */
    const TABLE_FIELD_AUTOMATION_ID = "automation_id";

    /** 
     * automation_add_on_id 
     * @field $automationAddOnId
     * @type int
     * @mysqlType unsignedBigInteger
    */
    const TABLE_FIELD_AUTOMATION_ADD_ON_ID = "automation_add_on_id";

    /** 
     * option 
     * @field $option
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_OPTION = "option";

    /** 
     * value 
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
        self::TABLE_FIELD_AUTOMATION_ID,
        self::TABLE_FIELD_AUTOMATION_ADD_ON_ID,
        self::TABLE_FIELD_OPTION,
        self::TABLE_FIELD_VALUE,
    ];


    /**
     * @field automation_id
     * @table automations
     * @referenceField id
     * Many To One
    */
    public function automation(): BelongsTo
    {
        return $this->belongsTo(Automation::class);
    }

    /**
     * @field automation_add_on_id
     * @table automation_add_ons
     * @referenceField id
     * Many To One
    */
    public function automationAddOn(): BelongsTo
    {
        return $this->belongsTo(AutomationAddOn::class);
    }
}
