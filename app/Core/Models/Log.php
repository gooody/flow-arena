<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;

/**
 * Class Log
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  int $status
 * @property  string $automationTitle
 * @property  int $automationId
 * @property  int|null $automationAddOnId
 * @property  string $message
 * @property  string|null $data
 * @property  string $createdAt
 */
class Log extends Model
{
    /** 
     * logs
     * @type string
    */
    const TABLE_NAME = "logs";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * status 
     * @field $status
     * @type int
     * @mysqlType tinyint
    */
    const TABLE_FIELD_STATUS = "status";

    /** 
     * automationTitle 
     * @field $automationTitle
     * @type string
     * @mysqlType varchar
    */
    const TABLE_FIELD_AUTOMATION_TITLE = "automation_title";

    /** 
     * automationId 
     * @field $automationId
     * @type int
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_AUTOMATION_ID = "automation_id";

    /** 
     * automationAddOnId 
     * @field $automationAddOnId
     * @type int|null
     * @mysqlType bigint unsigned
    */
    const TABLE_FIELD_AUTOMATION_ADD_ON_ID = "automation_add_on_id";

    /** 
     * message 
     * @field $message
     * @type string
     * @mysqlType text
    */
    const TABLE_FIELD_MESSAGE = "message";

    /** 
     * data 
     * @field $data
     * @type string|null
     * @mysqlType json
    */
    const TABLE_FIELD_DATA = "data";

    /** 
     * createdAt 
     * @field $createdAt
     * @type \Carbon\Carbon|null
     * @mysqlType timestamp
    */
    const TABLE_FIELD_CREATED_AT = "created_at";

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        self::TABLE_FIELD_STATUS,
        self::TABLE_FIELD_AUTOMATION_ID,
        self::TABLE_FIELD_AUTOMATION_TITLE,
        self::TABLE_FIELD_AUTOMATION_ADD_ON_ID,
        self::TABLE_FIELD_MESSAGE,
        self::TABLE_FIELD_DATA,
    ];

    protected $casts = [
        self::TABLE_FIELD_DATA => 'array',
    ];

}
