<?php

namespace App\Core\Models;
use App\Common\Base\Database\Model;

/**
 * Class AddOn
 * @package App\Core\Models
 *
 * @property  int $id
 * @property  bool $enabled
 * @property  string $title
 * @property  string $alias
 * @property  string $block_type
 * @property  string $description
 * @property  string $language
 * @property  string $version
 * @property  string $created_at
 * @property  string $updated_at
 */
class AddOn extends Model
{
    /** 
     * addons
     * @type string
    */
    const TABLE_NAME = "add_ons";

    /** 
     * id 
     * @field $id
     * @type int
     * @mysqlType bigInteger
    */
    const TABLE_FIELD_ID = "id";

    /** 
     * status 
     * @field $status
     * @type bool
     * @mysqlType tinyint
    */
    const TABLE_FIELD_STATUS = "status";

    /** 
     * title 
     * @field $title
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_TITLE = "title";

    /** 
     * alias 
     * @field $alias
     * @type string
     * @mysqlType varchar
    */
    const TABLE_FIELD_ALIAS = "alias";
    
    /** 
     * block_type 
     * @field $block_type
     * @type string
     * @mysqlType varchar
    */
    const TABLE_FIELD_BLOCK_TYPE = "block_type";
    
    /** 
     * description 
     * @field $description
     * @type string
     * @mysqlType text
    */
    const TABLE_FIELD_DESCRIPTION = "description";

    /** 
     * language 
     * @field $language
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_LANGUAGE = "language";

    /** 
     * version 
     * @field $version
     * @type string
     * @mysqlType string
    */
    const TABLE_FIELD_VERSION = "version";

    /** 
     * created_at 
     * @field $created_at
     * @type \Carbon\Carbon
     * @mysqlType timestamp
    */
    const TABLE_FIELD_CREATED_AT = "created_at";

    /** 
     * updated_at 
     * @field $updated_at
     * @type \Carbon\Carbon
     * @mysqlType timestamp
    */
    const TABLE_FIELD_UPDATED_AT = "updated_at";
}


